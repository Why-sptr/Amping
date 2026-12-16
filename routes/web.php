<?php

use App\Http\Controllers\Admin\ActivityController as AdminActivityController;
use App\Http\Controllers\Admin\BlogCategoryController as AdminBlogCategoryController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\BlogTagController as AdminBlogTagController;
use App\Http\Controllers\Admin\QnaController as AdminQnaController;
use App\Http\Controllers\Admin\TestimoniController as AdminTestimoniController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing.index');
})->name('landing.home');

Route::view('/about', 'landing.about')->name('landing.about');
Route::view('/activities', 'landing.activities')->name('landing.activities');
Route::view('/blog-details', 'landing.blog-details')->name('landing.blog-details');
Route::view('/blog', 'landing.blog')->name('landing.blog');
Route::view('/climbing', 'landing.climbing')->name('landing.climbing');
Route::view('/contact', 'landing.contact')->name('landing.contact');
Route::view('/gallery', 'landing.gallery')->name('landing.gallery');
Route::view('/team', 'landing.team')->name('landing.team');

Route::view('/admin', 'admins.index')->name('admins.index');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('activities', AdminActivityController::class);
    Route::resource('blogs', AdminBlogController::class);
    Route::resource('blog-categories', AdminBlogCategoryController::class)->except('show');
    Route::resource('blog-tags', AdminBlogTagController::class)->except('show');
    Route::resource('qnas', AdminQnaController::class);
    Route::resource('testimonis', AdminTestimoniController::class);
});
