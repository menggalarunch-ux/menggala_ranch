<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PaketWisataController;
use App\Http\Controllers\Api\ReservasiController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\UlasanController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Public routes
Route::post('/register', [AuthController::class, 'registerCustomer'])->name('api.register');
Route::post('/login/customer', [AuthController::class, 'loginCustomer'])->name('api.login.customer');
Route::post('/login/admin', [AuthController::class, 'loginAdmin'])->name('api.login.admin');

// Public Paket Wisata routes (for homepage)
Route::get('/paket-wisata', [PaketWisataController::class, 'index'])->name('api.paket.index');
Route::get('/paket-wisata/{id}', [PaketWisataController::class, 'show'])->name('api.paket.show');

// Protected Customer routes
Route::middleware('jwt.customer')->group(function () {
    Route::get('/me', [AuthController::class, 'me'])->name('api.me');
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');
    Route::post('/refresh', [AuthController::class, 'refresh'])->name('api.refresh');
    
    // Customer profile
    Route::get('/customer/profile', [CustomerController::class, 'profile'])->name('api.customer.profile');
    Route::put('/customer/profile', [CustomerController::class, 'updateProfile'])->name('api.customer.update');
    Route::put('/customer/password', [CustomerController::class, 'updatePassword'])->name('api.customer.password');
    
    // Customer reservations
    Route::get('/customer/reservations', [ReservasiController::class, 'customerReservations'])->name('api.customer.reservations');
    Route::get('/customer/reservations/{id}', [ReservasiController::class, 'show'])->name('api.customer.reservation.show');
    
    // Customer reviews
    Route::get('/customer/reviews', [UlasanController::class, 'customerReviews'])->name('api.customer.reviews');
    Route::post('/customer/reviews', [UlasanController::class, 'store'])->name('api.customer.reviews.store');
});

// Protected Admin routes
Route::middleware('jwt.admin')->group(function () {
    // Admin auth
    Route::get('/admin/me', [AuthController::class, 'me'])->name('api.admin.me');
    Route::post('/admin/logout', [AuthController::class, 'logout'])->name('api.admin.logout');
    
    // Paket Wisata CRUD
    Route::apiResource('admin/paket-wisata', PaketWisataController::class);
    
    // Reservasi management
    Route::get('/admin/reservasi', [ReservasiController::class, 'index'])->name('api.admin.reservasi.index');
    Route::get('/admin/reservasi/{id}', [ReservasiController::class, 'show'])->name('api.admin.reservasi.show');
    Route::delete('/admin/reservasi/{id}', [ReservasiController::class, 'destroy'])->name('api.admin.reservasi.destroy');
    
    // Customer management
    Route::get('/admin/customer', [CustomerController::class, 'index'])->name('api.admin.customer.index');
    Route::get('/admin/customer/{id}', [CustomerController::class, 'show'])->name('api.admin.customer.show');
    Route::put('/admin/customer/{id}', [CustomerController::class, 'update'])->name('api.admin.customer.update');
    Route::delete('/admin/customer/{id}', [CustomerController::class, 'destroy'])->name('api.admin.customer.destroy');
    
    // Ulasan management
    Route::get('/admin/ulasan', [UlasanController::class, 'index'])->name('api.admin.ulasan.index');
    Route::get('/admin/ulasan/{id}', [UlasanController::class, 'show'])->name('api.admin.ulasan.show');
    Route::delete('/admin/ulasan/{id}', [UlasanController::class, 'destroy'])->name('api.admin.ulasan.destroy');
});
