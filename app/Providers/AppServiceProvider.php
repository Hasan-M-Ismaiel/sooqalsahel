<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Category;
use App\Models\Region;
use App\Services\Sms\LogGateway;
use App\Services\Sms\MsgPlusGateway;
use App\Services\Sms\SmsGateway;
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
        $this->app->bind(SmsGateway::class, fn() => match (config('sms.driver')) {
            'msgplus' => new MsgPlusGateway(),
            default => new LogGateway(),
        });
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
