<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ========== HOME & EVENTS ROUTES ==========
// Home - Landing Page (Hero + Recent Events)
Route::get('/', [EventController::class, 'home'])->name('home');

// Events - Full Events List (All Events with Filters)
Route::get('/events', [EventController::class, 'index'])->name('events.index');

// ========== EVENT MANAGEMENT ROUTES ==========
Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
Route::post('/events', [EventController::class, 'store'])->name('events.store');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');

// My Events (Organiser/Admin only)
Route::get('/my-events', [EventController::class, 'myEvents'])->name('events.my')->middleware('auth');

// ========== BOOKING ROUTES ==========
Route::get('/bookings', [BookingController::class, 'myBookings'])->name('bookings.my');
Route::get('/events/{event}/book', [BookingController::class, 'create'])->name('bookings.create');
Route::post('/events/{event}/book', [BookingController::class, 'store'])->name('bookings.store');
Route::get('/bookings/{booking}/confirmation', [BookingController::class, 'confirmation'])->name('bookings.confirmation');
Route::delete('/bookings/{booking}', [BookingController::class, 'cancel'])->name('bookings.cancel');

// ========== ADMIN APPROVAL ROUTES ==========
Route::middleware(['auth'])->group(function () {
    Route::put('/admin/approve-organiser/{user}', [AdminController::class, 'approveOrganiser'])->name('admin.approve-organiser');
    Route::delete('/admin/reject-organiser/{user}', [AdminController::class, 'rejectOrganiser'])->name('admin.reject-organiser');
});

// ========== AUTHENTICATION ROUTES ==========
Auth::routes();

// ========== DASHBOARD ==========
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');