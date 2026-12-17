<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'region' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
        ]);

        $listings = Listing::published()
            ->with(['region', 'images', 'category'])
            ->when($request->filled('q'), fn($q) => $q->where('title', 'like', '%' . $request->q . '%'))
            ->when($request->filled('region'), fn($q) => $q->whereHas('region', fn($r) => $r->where('slug', $request->region)))
            ->when($request->filled('category'), fn($q) => $q->whereHas('category', fn($c) => $c->where('slug', $request->category)))
            ->when($request->boolean('featured'), fn($q) => $q->featured()->available())
            ->orderByRaw('sold_at IS NOT NULL')
            ->latest('published_at')
            ->paginate(12)
            ->withQueryString();

        return view('listings.index', compact('listings'));
    }

    public function show(Listing $listing)
    {
        $user = auth()->user();

        // الإعلان غير المنشور بيشوفو صاحبو والأدمن فقط
        abort_unless(
            $listing->status === Listing::STATUS_APPROVED
                || ($user && ($user->id === $listing->user_id || $user->isAdmin())),
            404
        );

        $listing->load(['user', 'category', 'region', 'images']);

        return view('listings.show', compact('listing'));
    }
}
