<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(): View
    {
        return view('landing.gallery', [
            'galleries' => Gallery::latest()->paginate(12),
        ]);
    }
}
