<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\FavoriteRouteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TripController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/seferler', [TripController::class, 'index'])->name('trips.index');
Route::get('/seferler/{trip}', [TripController::class, 'show'])->name('trips.show');

Route::get('/pnr-sorgula', [BookingController::class, 'pnrForm'])->name('pnr.form');
Route::post('/pnr-sorgula', [BookingController::class, 'pnrLookup'])->name('pnr.lookup');

Route::middleware(['auth', 'active.user'])->group(function () {
    Route::get('/koltuk-sec/{trip}', [BookingController::class, 'seatSelection'])->name('bookings.seats');
    Route::post('/koltuk-sec/{trip}', [BookingController::class, 'storeSeatSelection'])->name('bookings.seats.store');

    Route::get('/rezervasyon/{booking}/yolcular', [BookingController::class, 'editPassengers'])->name('bookings.passengers.edit');
    Route::put('/rezervasyon/{booking}/yolcular', [BookingController::class, 'updatePassengers'])->name('bookings.passengers.update');
    Route::get('/rezervasyon/{booking}/odeme', [BookingController::class, 'showPayment'])->name('bookings.payment.show');
    Route::post('/rezervasyon/{booking}/odeme', [BookingController::class, 'processPayment'])->name('bookings.payment.process');
    Route::get('/rezervasyon/{booking}/basarili', [BookingController::class, 'success'])->name('bookings.success');

    Route::get('/biletlerim', [BookingController::class, 'tickets'])->name('tickets.index');
    Route::get('/biletlerim/{booking}', [BookingController::class, 'showTicket'])->name('tickets.show');
    Route::post('/biletlerim/{booking}/iptal', [BookingController::class, 'cancel'])->name('tickets.cancel');

    Route::get('/favori-rotalar', [FavoriteRouteController::class, 'index'])->name('favorites.index');
    Route::post('/favori-rotalar', [FavoriteRouteController::class, 'store'])->name('favorites.store');
    Route::delete('/favori-rotalar/{favoriteRoute}', [FavoriteRouteController::class, 'destroy'])->name('favorites.destroy');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profil', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/dashboard', static fn () => redirect()->route('tickets.index'))->middleware(['auth'])->name('dashboard');

require __DIR__.'/admin.php';
require __DIR__.'/auth.php';
