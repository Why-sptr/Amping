<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogTag;
use App\Support\BlogContentSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class BlogController extends Controller
{
    public function index(): View
    {
        return view('admins.blog.index', [
            'blogs' => Blog::with(['category', 'tags'])->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admins.blog.create-edit', [
            'categories' => BlogCategory::orderBy('name')->get(),
            'tags' => BlogTag::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, BlogContentSanitizer $contentSanitizer): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug($request->input('slug') ?: $request->input('title')),
        ]);
        $this->sanitizeContentInput($request, $contentSanitizer);

        $validatedData = $request->validate([
            'category_id' => ['required', 'uuid', 'exists:blog_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('blogs', 'slug')],
            'excerpt' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['required', 'uuid', 'exists:blog_tags,id'],
        ]);
        $this->ensureContentIsNotEmpty($validatedData['content']);

        $tagIds = $validatedData['tags'] ?? [];
        unset($validatedData['tags']);

        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail')->store('blogs', 'public');
            if ($thumbnail === false) {
                throw new RuntimeException('The blog thumbnail could not be stored.');
            }
            $validatedData['thumbnail'] = $thumbnail;
        }

        $blog = Blog::create($validatedData);
        $blog->tags()->sync($tagIds);

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog created successfully.');
    }

    public function show(Blog $blog, BlogContentSanitizer $contentSanitizer): View
    {
        $blog->load(['category', 'tags']);
        $content = $blog->getAttribute('content');
        $contentHtml = $contentSanitizer->sanitize(\is_string($content) ? $content : '');

        return view('admins.blog.show', compact('blog', 'contentHtml'));
    }

    public function edit(Blog $blog, BlogContentSanitizer $contentSanitizer): View
    {
        $content = $blog->getAttribute('content');

        return view('admins.blog.create-edit', [
            'blog' => $blog->load('tags'),
            'contentHtml' => $contentSanitizer->sanitize(\is_string($content) ? $content : ''),
            'categories' => BlogCategory::orderBy('name')->get(),
            'tags' => BlogTag::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Blog $blog, BlogContentSanitizer $contentSanitizer): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug($request->input('slug') ?: $request->input('title')),
        ]);
        $this->sanitizeContentInput($request, $contentSanitizer);

        $validatedData = $request->validate([
            'category_id' => ['required', 'uuid', 'exists:blog_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('blogs', 'slug')->ignore($blog)],
            'excerpt' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['required', 'uuid', 'exists:blog_tags,id'],
        ]);
        $this->ensureContentIsNotEmpty($validatedData['content']);

        $tagIds = $validatedData['tags'] ?? [];
        unset($validatedData['tags']);

        $oldThumbnail = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnail = $request->file('thumbnail')->store('blogs', 'public');
            if ($thumbnail === false) {
                throw new RuntimeException('The blog thumbnail could not be stored.');
            }
            $oldThumbnail = $blog->getAttribute('thumbnail');
            $validatedData['thumbnail'] = $thumbnail;
        }

        $blog->update($validatedData);
        $blog->tags()->sync($tagIds);

        if (\is_string($oldThumbnail)) {
            Storage::disk('public')->delete($oldThumbnail);
        }

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog updated successfully.');
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        $thumbnail = $blog->getAttribute('thumbnail');
        $blog->delete();

        if (\is_string($thumbnail)) {
            Storage::disk('public')->delete($thumbnail);
        }

        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Blog deleted successfully.');
    }

    private function sanitizeContentInput(Request $request, BlogContentSanitizer $contentSanitizer): void
    {
        $content = $request->input('content');
        if (\is_string($content)) {
            $request->merge(['content' => $contentSanitizer->sanitize($content)]);
        }
    }

    private function ensureContentIsNotEmpty(string $content): void
    {
        if (trim(strip_tags($content)) === '') {
            throw ValidationException::withMessages([
                'content' => 'The content field is required.',
            ]);
        }
    }
}
