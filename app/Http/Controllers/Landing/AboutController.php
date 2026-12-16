<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Media;
use App\Models\Testimoni;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        return view('landing.about', [
            'aboutGalleries' => Gallery::latest()->limit(2)->get(),
            'mediaItems' => Media::latest()->get(),
            'testimonis' => Testimoni::latest()->limit(6)->get(),
        ]);
    }
}
