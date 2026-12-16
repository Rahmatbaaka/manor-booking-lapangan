<?php

use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CourtController;
use App\Http\Controllers\Admin\CourtUnavailabilityController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\SportCategoryController;
use App\Http\Controllers\Admin\VenueSettingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\UserBookingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', function (Request $request) {
    if ($request->user()?->is_admin()) {
        return redirect()->route('admin.dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        Route::get('/bookings', [UserBookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/create', [UserBookingController::class, 'create'])->name('bookings.create');
        Route::post('/bookings', [UserBookingController::class, 'store'])->name('bookings.store');
        Route::get('/bookings/{booking}/payment', [UserBookingController::class, 'payment'])->name('bookings.payment');
        Route::post('/bookings/{booking}/payment', [UserBookingController::class, 'upload_payment'])->name('bookings.upload_payment');
        Route::get('/bookings/{booking}/receipt', [UserBookingController::class, 'download_receipt'])->name('bookings.download_receipt');
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
        Route::patch('/bookings/{booking}/approve', [AdminBookingController::class, 'approve'])->name('bookings.approve');
        Route::patch('/bookings/{booking}/reject', [AdminBookingController::class, 'reject'])->name('bookings.reject');
        Route::get('/bookings/{booking}/receipt', [AdminBookingController::class, 'download_receipt'])->name('bookings.download_receipt');

        Route::get('/venue-settings', [VenueSettingController::class, 'edit'])->name('venue_settings.edit');
        Route::put('/venue-settings', [VenueSettingController::class, 'update'])->name('venue_settings.update');

        Route::resource('sport-categories', SportCategoryController::class)
            ->names('sport_categories')
            ->except(['show']);

        Route::resource('courts', CourtController::class)
            ->names('courts')
            ->except(['show']);

        Route::resource('unavailabilities', CourtUnavailabilityController::class)
            ->names('unavailabilities')
            ->only(['index', 'create', 'store', 'destroy']);

        Route::resource('payment-methods', PaymentMethodController::class)
            ->names('payment_methods')
            ->except(['show']);
    });

require __DIR__.'/auth.php';
