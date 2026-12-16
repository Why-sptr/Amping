<?php

use App\Http\Controllers\Admin\ActivityController as AdminActivityController;
use App\Http\Controllers\Admin\BlogCategoryController as AdminBlogCategoryController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\BlogTagController as AdminBlogTagController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\MediaController as AdminMediaController;
use App\Http\Controllers\Admin\QnaController as AdminQnaController;
use App\Http\Controllers\Admin\TestimoniController as AdminTestimoniController;
use App\Http\Controllers\Landing\AboutController;
use App\Http\Controllers\Landing\ActivityController as LandingActivityController;
use App\Http\Controllers\Landing\BlogController as LandingBlogController;
use App\Http\Controllers\Landing\ContactController;
use App\Http\Controllers\Landing\GalleryController;
use App\Http\Controllers\Landing\HomepageController;
use App\Http\Controllers\Landing\OurTeamController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomepageController::class, 'index'])->name('landing.home');

Route::get('/about', [AboutController::class, 'index'])->name('landing.about');
Route::get('/activities', [LandingActivityController::class, 'index'])->name('landing.activities');
Route::get('/activities/{activity}', [LandingActivityController::class, 'show'])->name('landing.activities.show');
Route::get('/blog', [LandingBlogController::class, 'index'])->name('landing.blog');
Route::get('/blog-details/{blog:slug}', [LandingBlogController::class, 'show'])->name('landing.blog-details');
Route::get('/contact', [ContactController::class, 'index'])->name('landing.contact');
Route::get('/gallery', [GalleryController::class, 'index'])->name('landing.gallery');
Route::get('/team', [OurTeamController::class, 'index'])->name('landing.team');

Route::view('/admin', 'admins.index')->name('admins.index');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('activities', AdminActivityController::class);
    Route::resource('blogs', AdminBlogController::class);
    Route::resource('blog-categories', AdminBlogCategoryController::class)->except('show');
    Route::resource('blog-tags', AdminBlogTagController::class)->except('show');
    Route::resource('galleries', AdminGalleryController::class)->except('show');
    Route::resource('qnas', AdminQnaController::class);
    Route::resource('testimonis', AdminTestimoniController::class);
    Route::resource('media', AdminMediaController::class)->except('show');
});
