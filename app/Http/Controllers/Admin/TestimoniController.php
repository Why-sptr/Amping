<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimoni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class TestimoniController extends Controller
{
    public function index(): View
    {
        return view('admins.testimoni.index', [
            'testimonis' => Testimoni::latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admins.testimoni.create-edit');
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        $avatar = $request->file('avatar')->store('testimonis', 'public');
        if ($avatar === false) {
            throw new RuntimeException('The testimonial avatar could not be stored.');
        }
        $validatedData['avatar'] = $avatar;

        Testimoni::create($validatedData);

        return redirect()
            ->route('admin.testimonis.index')
            ->with('success', 'Testimonial created successfully.');
    }

    public function show(Testimoni $testimoni): View
    {
        return view('admins.testimoni.show', compact('testimoni'));
    }

    public function edit(Testimoni $testimoni): View
    {
        return view('admins.testimoni.create-edit', compact('testimoni'));
    }

    public function update(Request $request, Testimoni $testimoni): RedirectResponse
    {
        $validatedData = $request->validate([
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);

        $oldAvatar = null;
        if ($request->hasFile('avatar')) {
            $avatar = $request->file('avatar')->store('testimonis', 'public');
            if ($avatar === false) {
                throw new RuntimeException('The testimonial avatar could not be stored.');
            }
            $oldAvatar = $testimoni->getAttribute('avatar');
            $validatedData['avatar'] = $avatar;
        }

        $testimoni->update($validatedData);

        if (\is_string($oldAvatar)) {
            Storage::disk('public')->delete($oldAvatar);
        }

        return redirect()
            ->route('admin.testimonis.index')
            ->with('success', 'Testimonial updated successfully.');
    }

    public function destroy(Testimoni $testimoni): RedirectResponse
    {
        $avatar = $testimoni->getAttribute('avatar');
        $testimoni->delete();

        if (\is_string($avatar)) {
            Storage::disk('public')->delete($avatar);
        }

        return redirect()
            ->route('admin.testimonis.index')
            ->with('success', 'Testimonial deleted successfully.');
    }
}
