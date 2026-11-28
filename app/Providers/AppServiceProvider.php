<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Category;
use App\Models\Region;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\URL;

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
        if (app()->isProduction()) {
            URL::forceScheme('https');
        }
        
        $this->loadJsonTranslationsFrom(base_path('lang/custom'));

        Paginator::defaultView('vendor.pagination.site');

        View::composer('partials.search-bar', function ($view) {
            $view->with([
                'categories' => Category::orderBy('sort_order')->get(),
                'regions' => Region::orderBy('sort_order')->get(),
            ]);
        });
    }
}
