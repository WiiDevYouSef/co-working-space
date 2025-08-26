<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Route::get('/', function () {
//     return Inertia::render('welcome');
// })->name('home');


Route::get('/', [HomeController::class, 'index'])->name('home');



use App\Http\Controllers\BookingController;
use App\Http\Controllers\SpaceController;
use App\Http\Controllers\Auth\BladeAuthController;

// Spaces routes
Route::get('/spaces', [SpaceController::class, 'index'])->name('spaces.index');
Route::get('/spaces/{space}', [SpaceController::class, 'show'])->name('spaces.show');

// Bookings routes (resource with shallow nesting)
Route::resource('spaces.bookings', BookingController::class)->shallow()->except(['edit', 'update']);

// General bookings route for user's bookings
Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index')->middleware('auth');

// Blade Authentication Routes (for booking system)
Route::middleware('guest')->group(function () {
    Route::get('/auth/login', [BladeAuthController::class, 'showLogin'])->name('blade.login');
    Route::post('/auth/login', [BladeAuthController::class, 'login']);
    Route::get('/auth/register', [BladeAuthController::class, 'showRegister'])->name('blade.register');
    Route::post('/auth/register', [BladeAuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/auth/logout', [BladeAuthController::class, 'logout'])->name('blade.logout');
});



Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});
 
require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
