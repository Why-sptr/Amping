<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ActivityController as AdminActivityController;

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
});
