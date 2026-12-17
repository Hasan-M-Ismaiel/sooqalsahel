<?php

use App\Http\Controllers\AccountBannerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccountListingController;
use App\Http\Controllers\BannerReceiptController;
use App\Http\Controllers\ListingSoldController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ReceiptController;

Route::get('/', HomeController::class)->name('home');
Route::get('/listings', [ListingController::class, 'index'])->name('listings.index');
Route::get('/listings/{listing}', [ListingController::class, 'show'])->name('listings.show');

Route::view('/terms', 'pages.terms')->name('terms');
Route::view('/about', 'pages.about')->name('about');
Route::view('/privacy', 'pages.privacy')->name('privacy');
Route::view('/contact', 'pages.contact')->name('contact');

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// بعد الدخول نروح لقائمة إعلانات المعلن
Route::redirect('/dashboard', '/account/listings')
    ->middleware('auth')
    ->name('dashboard');

Route::get('/lang/{locale}', LocaleController::class)->name('lang.switch');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('account')->name('account.')->middleware('verified')->group(function () {
        Route::view('new', 'account.choose')->name('new');
        Route::resource('listings', AccountListingController::class)->except('show');
        Route::resource('banners', AccountBannerController::class)->except('show');
    });

    Route::get('/receipts/{listing}', ReceiptController::class)->name('receipts.show');
    Route::get('/banner-receipts/{banner}', BannerReceiptController::class)->name('banner-receipts.show');

    Route::patch('/listings/{listing}/sold', ListingSoldController::class)
        ->middleware('verified')
        ->name('listings.sold');
});

require __DIR__ . '/auth.php';
