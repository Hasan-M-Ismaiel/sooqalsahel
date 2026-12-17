<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Listing;

class HomeController extends Controller
{
    public function __invoke()
    {
        $banners = Banner::active()
            ->with('company')
            ->inRandomOrder()
            ->limit(config('souq.banner.max_active'))
            ->get();

        $featured = Listing::published()->featured()->available()
            ->with(['region', 'images', 'category'])
            ->inRandomOrder()
            ->limit(4)
            ->get();

        $latest = Listing::published()
            ->with(['region', 'images', 'category'])
            ->orderByRaw('sold_at IS NOT NULL')
            ->latest('published_at')
            ->paginate(8)
            ->withQueryString();

        $categories = Category::orderBy('sort_order')->get();

        return view('home', compact('banners', 'featured', 'latest', 'categories'));
    }
}
