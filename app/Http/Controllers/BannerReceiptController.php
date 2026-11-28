<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\Support\Facades\Storage;

class BannerReceiptController extends Controller
{
    public function __invoke(Banner $banner)
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
        abort_unless($banner->payment_receipt && Storage::exists($banner->payment_receipt), 404);

        return Storage::response($banner->payment_receipt, null, [
            'Cache-Control' => 'private, no-store',
        ]);
    }
}