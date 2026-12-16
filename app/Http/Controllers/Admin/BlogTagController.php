<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogTag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogTagController extends Controller
{
    public function index(): View
    {
        return view('admins.blog_tag.index', [
            'tags' => BlogTag::withCount('blogs')->orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admins.blog_tag.create-edit');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug($request->input('slug') ?: $request->input('name')),
        ]);

        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('blog_tags', 'slug')],
        ]);

        BlogTag::create($validatedData);

        return redirect()
            ->route('admin.blog-tags.index')
            ->with('success', 'Blog tag created successfully.');
    }

    public function edit(BlogTag $blog_tag): View
    {
        return view('admins.blog_tag.create-edit', ['tag' => $blog_tag]);
    }

    public function update(Request $request, BlogTag $blog_tag): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug($request->input('slug') ?: $request->input('name')),
        ]);

        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('blog_tags', 'slug')->ignore($blog_tag)],
        ]);

        $blog_tag->update($validatedData);

        return redirect()
            ->route('admin.blog-tags.index')
            ->with('success', 'Blog tag updated successfully.');
    }

    public function destroy(BlogTag $blog_tag): RedirectResponse
    {
        $blog_tag->delete();

        return redirect()
            ->route('admin.blog-tags.index')
            ->with('success', 'Blog tag deleted successfully.');
    }
}
