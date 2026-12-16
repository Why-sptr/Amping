<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(): View
    {
        return view('admins.activities.index', [
            'activities' => Activity::latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admins.activities.create-edit');
    }

    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'banner_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'icon' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $validatedData['banner_image'] = $request->file('banner_image')->store('activities', 'public');
        $validatedData['image'] = $request->file('image')->store('activities', 'public');

        Activity::create($validatedData);

        return redirect()
            ->route('admin.activities.index')
            ->with('success', 'Activity created successfully.');
    }

    public function show(Activity $activity): View
    {
        return view('admins.activities.show', compact('activity'));
    }

    public function edit(Activity $activity): View
    {
        return view('admins.activities.create-edit', compact('activity'));
    }

    public function update(Request $request, Activity $activity): RedirectResponse
    {
        $validatedData = $request->validate([
            'banner_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'icon' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $oldImages = [];
        if ($request->hasFile('banner_image')) {
            $oldImages[] = (string) $activity->getAttribute('banner_image');
            $validatedData['banner_image'] = $request->file('banner_image')->store('activities', 'public');
        }
        if ($request->hasFile('image')) {
            $oldImages[] = (string) $activity->getAttribute('image');
            $validatedData['image'] = $request->file('image')->store('activities', 'public');
        }

        $activity->update($validatedData);
        Storage::disk('public')->delete($oldImages);

        return redirect()
            ->route('admin.activities.index')
            ->with('success', 'Activity updated successfully.');
    }

    public function destroy(Activity $activity): RedirectResponse
    {
        $images = [
            (string) $activity->getAttribute('banner_image'),
            (string) $activity->getAttribute('image'),
        ];
        $activity->delete();
        Storage::disk('public')->delete($images);

        return redirect()
            ->route('admin.activities.index')
            ->with('success', 'Activity deleted successfully.');
    }
}
