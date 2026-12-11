<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BrowseGigController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GigListingController;
use App\Http\Controllers\GigPageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProviderController;

Route::inertia('/', 'Welcome', [
    'canRegister' => Features::enabled(Features::registration()),
])->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::get('browse-gigs', BrowseGigController::class)->name('browse-gigs');

    Route::get('booking-list', [BookingController::class, 'index'])->name('booking-list');
    Route::post('gigs/{gig}/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::patch('bookings/{booking}', [BookingController::class, 'respond'])->name('bookings.respond');
    Route::patch('bookings/{booking}/complete', [BookingController::class, 'complete'])->name('bookings.complete');
    Route::post('bookings/{booking}/review', [BookingController::class, 'review'])->name('bookings.review');

    Route::get('gigs/{gig}', GigPageController::class)->whereNumber('gig')->name('gigs.show');
    Route::get('people/{user}', ProviderController::class)->whereNumber('user')->name('providers.show');

    Route::get('profile', [ProfileController::class, 'show'])->name('profile-page');
    Route::get('my-gigs', [GigListingController::class, 'index'])->name('my-gigs');
    Route::get('my-gigs/drafts', [GigListingController::class, 'drafts'])->name('my-gigs.drafts');
});

// Routes for CRUD services/gigs
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('add-gig', [GigListingController::class, 'create'])->name('gigs.create');
    Route::post('gigs', [GigListingController::class, 'store'])->name('gigs.store');
    Route::post('gigs/draft', [GigListingController::class, 'saveDraft'])->name('gigs.store.draft');
    Route::get('gigs/{gig}/edit', [GigListingController::class, 'edit'])->name('gigs.edit');
    Route::post('gigs/{gig}', [GigListingController::class, 'update'])->name('gigs.update');
    Route::post('gigs/{gig}/draft', [GigListingController::class, 'updateDraft'])->name('gigs.update.draft');
    Route::patch('gigs/{gig}/status', [GigListingController::class, 'toggleStatus'])->name('gigs.status');
    Route::delete('gigs/{gig}', [GigListingController::class, 'destroy'])->name('gigs.destroy');
});

require __DIR__.'/settings.php';
