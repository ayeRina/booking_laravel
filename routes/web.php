<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BeachController;

Route::get('/', [BeachController::class, 'index'])->name('home');
Route::get('/rooms', [BeachController::class, 'rooms'])->name('rooms');
Route::get('/gallery', [BeachController::class, 'gallery'])->name('gallery');
Route::get('/book', [BeachController::class, 'showBookingForm'])->name('book');
Route::post('/book', [BeachController::class, 'storeBooking'])->name('book.store');
Route::redirect('/my.bookings', '/my-bookings');
Route::get('/my-bookings', [BeachController::class, 'myBookings'])->name('my.bookings')->middleware('auth');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users');
    Route::get('/admin/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'show'])->name('admin.users.show');
    Route::get('/admin/users/{user}/edit', [\App\Http\Controllers\Admin\UserController::class, 'edit'])->name('admin.users.edit');
    Route::patch('/admin/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/admin/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('admin.users.destroy');

    Route::get('/admin/bookings', [\App\Http\Controllers\Admin\BookingController::class, 'index'])->name('admin.bookings');
    Route::get('/admin/bookings/{booking}', [\App\Http\Controllers\Admin\BookingController::class, 'show'])->name('admin.bookings.show');
    Route::patch('/admin/bookings/{booking}/status', [\App\Http\Controllers\Admin\BookingController::class, 'updateStatus'])->name('admin.bookings.status');
    Route::delete('/admin/bookings/{booking}', [\App\Http\Controllers\Admin\BookingController::class, 'destroy'])->name('admin.bookings.destroy');

    Route::get('/admin/calendar', [\App\Http\Controllers\Admin\CalendarController::class, 'index'])->name('admin.calendar');
    Route::post('/admin/calendar/blocks', [\App\Http\Controllers\Admin\CalendarController::class, 'storeBlock'])->name('admin.calendar.blocks.store');

    Route::get('/admin/reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('admin.reports');
});

require __DIR__.'/auth.php';

Route::get('/dashboard', function () {
	return view('dashboard');
})->middleware('auth')->name('dashboard');
