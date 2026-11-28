<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Support\Facades\Storage;

class ReceiptController extends Controller
{
    public function __invoke(Listing $listing)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
        abort_unless($listing->payment_receipt && Storage::exists($listing->payment_receipt), 404);

        return Storage::response($listing->payment_receipt, null, [
            'Cache-Control' => 'private, no-store',
        ]);
    }
}