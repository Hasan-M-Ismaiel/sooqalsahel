<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const SUPPORTED = ['ar', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        // لوحة الأدمن وطلبات Livewire الخاصة بها: عربي دائماً
        if ($request->is('admin', 'admin/*', 'livewire*')) {
            return $next($request);
        }

        $locale = $request->cookie('locale');

        if (! in_array($locale, self::SUPPORTED, true)) {
            $locale = config('app.locale');
        }

        app()->setLocale($locale);
        Carbon::setLocale($locale); // لتظهر "منذ ساعتين" / "2 hours ago"

        return $next($request);
    }
}