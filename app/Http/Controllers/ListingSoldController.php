<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class ListingSoldController extends Controller
{
    public function __invoke(Listing $listing): RedirectResponse
    {
        Gate::authorize('markSold', $listing);

        abort_unless($listing->status === Listing::STATUS_APPROVED, 403);

        $listing->forceFill(['sold_at' => $listing->sold_at ? null : now()])->save();

        return back()->with('status', __('تم تحديث حالة الإعلان.'));
    }
}