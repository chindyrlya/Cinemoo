<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\MovieController as AdminMovieController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\UserController;

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/movies', [MovieController::class, 'index'])
    ->name('movies');

Route::get('/movies/{movie}', [MovieController::class, 'show'])
    ->name('movie.detail');

/*
|--------------------------------------------------------------------------
| ALUR BOOKING
| /movies/{id} -> pilih jadwal -> /seats/{movie}/{time} -> pilih kursi
|   -> /checkout/payment -> pilih metode bayar -> bayar QRIS -> sukses
|--------------------------------------------------------------------------
*/

Route::get('/seats/{movie}/{time}', [BookingController::class, 'seats'])
    ->name('booking.seats');

Route::post('/seats/choose', [BookingController::class, 'chooseSeats'])
    ->name('booking.chooseSeats');

Route::get('/checkout/payment', [BookingController::class, 'checkout'])
    ->name('checkout.payment');

Route::post('/checkout/payment', [BookingController::class, 'processPayment'])
    ->name('checkout.processPayment');

Route::post('/checkout/confirm', [BookingController::class, 'confirmPayment'])
    ->name('checkout.confirm');

Route::get('/checkout/success/{booking}', [BookingController::class, 'success'])
    ->name('checkout.success');

Route::get('/events', [EventController::class, 'index'])->name('events');
Route::post('/events/book', [EventController::class, 'book'])->name('events.book');

// ============================================================
// 2. TAMBAH ROUTE AUTH INI KE web.php
// ============================================================
    Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});
 
    Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');


// ============================================================
// USER ROUTES
// ============================================================
    Route::middleware('auth')->group(function () {

    Route::get('/my-bookings', [UserController::class, 'myBookings'])
        ->name('user.my-bookings');

    Route::patch('/notifications/{notification}/read', [UserController::class, 'readNotification'])
        ->name('notifications.read');

});


// ============================================================
// ADMIN ROUTES
// ============================================================
    Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    // Dashboard
    Route::get('/', [AdminDashboardController::class, 'index'])
        ->name('dashboard');

    // Kelola Film
    Route::resource('movies', AdminMovieController::class)
        ->except(['show']);

    // Kelola Event
    Route::resource('events', AdminEventController::class)
        ->except(['show']);

    Route::patch('events/bookings/{booking}/confirm', [AdminEventController::class, 'confirmBooking'])
        ->name('events.bookings.confirm');

    Route::patch('events/bookings/{booking}/reject', [AdminEventController::class, 'rejectBooking'])
        ->name('events.bookings.reject');

    // Kelola Booking Tiket
    Route::get('bookings', [AdminBookingController::class, 'index'])
        ->name('bookings.index');

    Route::patch('bookings/{booking}/cancel', [AdminBookingController::class, 'cancel'])
        ->name('bookings.cancel');

    // Kelola User
    Route::get('users', [AdminUserController::class, 'index'])
        ->name('users.index');

    Route::patch('users/{user}/toggle-role', [AdminUserController::class, 'toggleRole'])
        ->name('users.toggleRole');

    Route::delete('users/{user}', [AdminUserController::class, 'destroy'])
        ->name('users.destroy');
});