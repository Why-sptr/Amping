<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Blog;
use App\Models\Gallery;
use App\Models\Media;
use App\Models\Testimoni;
use Illuminate\View\View;

class HomepageController extends Controller
{
    public function index(): View
    {
        $activities = Activity::latest()->limit(3)->get();

        foreach ($activities as $activity) {
            $activity->setAttribute('description', trim((string) $activity->getAttribute('description')));
        }

        return view('landing.index', [
            'activities' => $activities,
            'galleries' => Gallery::latest()->limit(10)->get(),
            'mediaItems' => Media::latest()->get(),
            'testimonis' => Testimoni::latest()->limit(6)->get(),
            'blogs' => Blog::with('category')->latest()->limit(3)->get(),
        ]);
    }
}
