<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use App\Support\BlogContentSanitizer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $search = \is_string($search) ? trim($search) : '';
        $categorySlug = $request->query('category');
        $categorySlug = \is_string($categorySlug) ? trim($categorySlug) : '';
        $tagSlug = $request->query('tag');
        $tagSlug = \is_string($tagSlug) ? trim($tagSlug) : '';

        $blogs = Blog::query()
            ->with(['category', 'tags'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%");
                });
            })
            ->when($categorySlug !== '', function (Builder $query) use ($categorySlug): void {
                $query->whereHas('category', function (Builder $query) use ($categorySlug): void {
                    $query->where('slug', $categorySlug);
                });
            })
            ->when($tagSlug !== '', function (Builder $query) use ($tagSlug): void {
                $query->whereHas('tags', function (Builder $query) use ($tagSlug): void {
                    $query->where('slug', $tagSlug);
                });
            })
            ->latest()
            ->paginate(4)
            ->withQueryString();

        return view('landing.blog', array_merge(
            ['blogs' => $blogs],
            $this->sidebarData()
        ));
    }

    public function show(Blog $blog, BlogContentSanitizer $contentSanitizer): View
    {
        $blog->load(['category', 'tags']);
        $content = $blog->getAttribute('content');
        $contentHtml = $contentSanitizer->sanitize(\is_string($content) ? $content : '');

        return view('landing.blog-details', array_merge(
            compact('blog', 'contentHtml'),
            $this->sidebarData($blog)
        ));
    }

    private function sidebarData(?Blog $currentBlog = null): array
    {
        $recentBlogs = Blog::query()->with('category');

        if ($currentBlog !== null) {
            $recentBlogs->whereKeyNot($currentBlog->getKey());
        }

        return [
            'recentBlogs' => $recentBlogs->latest()->limit(3)->get(),
            'categories' => BlogCategory::query()
                ->whereHas('blogs')
                ->withCount('blogs')
                ->orderBy('name')
                ->get(),
            'popularTags' => BlogTag::query()
                ->whereHas('blogs')
                ->withCount('blogs')
                ->orderByDesc('blogs_count')
                ->orderBy('name')
                ->limit(8)
                ->get(),
        ];
    }
}
