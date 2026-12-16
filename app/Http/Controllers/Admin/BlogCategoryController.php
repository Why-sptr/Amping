<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogCategoryController extends Controller
{
    public function index(): View
    {
        return view('admins.blog_category.index', [
            'categories' => BlogCategory::withCount('blogs')->orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admins.blog_category.create-edit');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug($request->input('slug') ?: $request->input('name')),
        ]);

        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('blog_categories', 'slug')],
        ]);

        BlogCategory::create($validatedData);

        return redirect()
            ->route('admin.blog-categories.index')
            ->with('success', 'Blog category created successfully.');
    }

    public function edit(BlogCategory $blog_category): View
    {
        return view('admins.blog_category.create-edit', ['category' => $blog_category]);
    }

    public function update(Request $request, BlogCategory $blog_category): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug($request->input('slug') ?: $request->input('name')),
        ]);

        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('blog_categories', 'slug')->ignore($blog_category)],
        ]);

        $blog_category->update($validatedData);

        return redirect()
            ->route('admin.blog-categories.index')
            ->with('success', 'Blog category updated successfully.');
    }

    public function destroy(BlogCategory $blog_category): RedirectResponse
    {
        $thumbnails = $blog_category->blogs()
            ->whereNotNull('thumbnail')
            ->pluck('thumbnail');
        $blog_category->delete();
        Storage::disk('public')->delete($thumbnails->all());

        return redirect()
            ->route('admin.blog-categories.index')
            ->with('success', 'Blog category deleted successfully.');
    }
}
