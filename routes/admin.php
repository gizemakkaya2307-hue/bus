<?php

use App\Http\Controllers\Admin\AuditLogController as AdminAuditLogController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\BusController as AdminBusController;
use App\Http\Controllers\Admin\CityController as AdminCityController;
use App\Http\Controllers\Admin\CompanyController as AdminCompanyController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\NotificationLogController as AdminNotificationLogController;
use App\Http\Controllers\Admin\OutboxMessageController as AdminOutboxMessageController;
use App\Http\Controllers\Admin\TripController as AdminTripController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'active.user', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('cities', CityController::class);
    Route::resource('companies', CompanyController::class);
    Route::resource('buses', BusController::class);
    Route::resource('trips', TripController::class);
    Route::resource('bookings', BookingController::class)->only(['index', 'show']);
    Route::resource('users', UserController::class)->only(['index', 'show']);
    Route::resource('outbox', OutboxMessageController::class)->only(['index']);
    Route::resource('notifications', NotificationLogController::class)->only(['index']);
    Route::resource('audits', AuditLogController::class)->only(['index']);
    Route::resource('payments', PaymentController::class);
    Route::resource('tickets', TicketController::class)->only(['index']);
    Route::resource('cancellations', CancellationRequestController::class)->only(['index']);

    Route::resource('cities', AdminCityController::class)->except('show');
    Route::resource('companies', AdminCompanyController::class)->except('show');
    Route::resource('buses', AdminBusController::class)->except('show');
    Route::resource('trips', AdminTripController::class)->except('show');

    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/cancel', [AdminBookingController::class, 'cancel'])->name('bookings.cancel');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');

    Route::get('/outbox', [AdminOutboxMessageController::class, 'index'])->name('outbox.index');
    Route::get('/notifications', [AdminNotificationLogController::class, 'index'])->name('notifications.index');
    Route::get('/audits', [AdminAuditLogController::class, 'index'])->name('audits.index');
});
