<?php

use App\Http\Controllers\Admin\AccommodationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Customer\BookingController as CustomerBookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Management\BookingManagementController;
use App\Http\Controllers\Management\PaymentManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class)->except('show');
    Route::resource('accommodations', AccommodationController::class);
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::post('reports', [ReportController::class, 'store'])->name('reports.store');
    Route::get('reports/export', [ReportController::class, 'export'])->name('reports.export');
});

Route::middleware(['auth', 'role:admin,staff'])->prefix('management')->name('management.')->group(function () {
    Route::get('bookings', [BookingManagementController::class, 'index'])->name('bookings.index');
    Route::get('bookings/{booking}', [BookingManagementController::class, 'show'])->name('bookings.show');
    Route::patch('bookings/{booking}/status', [BookingManagementController::class, 'updateStatus'])->name('bookings.status');
    Route::patch('bookings/{booking}/check-in', [BookingManagementController::class, 'checkIn'])->name('bookings.check-in');
    Route::patch('bookings/{booking}/check-out', [BookingManagementController::class, 'checkOut'])->name('bookings.check-out');

    Route::get('payments', [PaymentManagementController::class, 'index'])->name('payments.index');
    Route::post('bookings/{booking}/payments', [PaymentManagementController::class, 'store'])->name('payments.store');
});

Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('bookings', [CustomerBookingController::class, 'index'])->name('bookings.index');
    Route::get('bookings/create', [CustomerBookingController::class, 'create'])->name('bookings.create');
    Route::post('bookings', [CustomerBookingController::class, 'store'])->name('bookings.store');
    Route::get('bookings/{booking}', [CustomerBookingController::class, 'show'])->name('bookings.show');
    Route::patch('bookings/{booking}/cancel', [CustomerBookingController::class, 'cancel'])->name('bookings.cancel');
});
