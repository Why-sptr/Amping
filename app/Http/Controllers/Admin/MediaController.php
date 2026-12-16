<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class MediaController extends Controller
{
    public function index(): View
    {
        return view('admins.media.index', [
            'mediaItems' => Media::latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admins.media.create-edit');
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $image = $request->file('image')->store('media', 'public');
        if ($image === false) {
            throw new RuntimeException('The media image could not be stored.');
        }
        $validatedData['image'] = $image;

        Media::create($validatedData);

        return redirect()->route('admin.media.index')->with('success', 'Media created successfully.');
    }

    public function edit(Media $medium): View
    {
        return view('admins.media.create-edit', ['mediaItem' => $medium]);
    }

    public function update(Request $request, Media $medium): RedirectResponse
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $oldImage = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('media', 'public');
            if ($image === false) {
                throw new RuntimeException('The media image could not be stored.');
            }
            $oldImage = $medium->getAttribute('image');
            $validatedData['image'] = $image;
        }

        $medium->update($validatedData);

        if (is_string($oldImage)) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('admin.media.index')->with('success', 'Media updated successfully.');
    }

    public function destroy(Media $medium): RedirectResponse
    {
        $image = $medium->getAttribute('image');
        $medium->delete();

        if (is_string($image)) {
            Storage::disk('public')->delete($image);
        }

        return redirect()->route('admin.media.index')->with('success', 'Media deleted successfully.');
    }
}
