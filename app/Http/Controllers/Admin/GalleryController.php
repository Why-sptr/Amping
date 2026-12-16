<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        return view('admins.galleries.index', [
            'galleries' => Gallery::latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admins.galleries.create-edit');
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $validatedData['image'] = $request->file('image')->store('galleries', 'public');
        Gallery::create($validatedData);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Gallery image created successfully.');
    }

    public function edit(Gallery $gallery): View
    {
        return view('admins.galleries.create-edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $validatedData = $request->validate([
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $oldImage = null;
        if ($request->hasFile('image')) {
            $oldImage = (string) $gallery->image;
            $validatedData['image'] = $request->file('image')->store('galleries', 'public');
        }

        $gallery->update($validatedData);

        if ($oldImage !== null) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Gallery image updated successfully.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $image = (string) $gallery->image;
        $gallery->delete();
        Storage::disk('public')->delete($image);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Gallery image deleted successfully.');
    }
}
