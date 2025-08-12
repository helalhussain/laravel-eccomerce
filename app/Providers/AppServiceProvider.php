<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use App\Models\Category;
use App\Models\Setting;
use View;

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
        $general = gs();
        $viewShare['general'] = $general;
        view()->share($viewShare);
        view()->share('categories', $categories=Category::all());
        view()->share('setting', $setting = Setting::first());

        Paginator::useBootstrap();

        view()->composer('layouts.admin.partials.script', function ($view) {
            $view->with([
                'permissions' => auth()->check() ? auth()->user()->role?->permissions : []
            ]);
        });
    }
}
