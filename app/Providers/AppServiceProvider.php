<?php

namespace App\Providers;

use App\Models\Activity;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('landing.layouts.navbar', function ($view): void {
            $view->with('navActivities', Activity::query()
                ->select(['id', 'title'])
                ->orderBy('title')
                ->get());
        });
    }
}
