<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

// =====================
// 🏠 FRONTEND ROUTES
// =====================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cars', [HomeController::class, 'cars'])->name('cars');

// Car detail page (frontend)
Route::get('/cars/{id}', [HomeController::class, 'carDetail'])->name('car.detail');

Route::get('/services', [HomeController::class, 'service'])->name('service');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/reservation', [HomeController::class, 'reservation'])->name('reservation');
// =====================
// 🔐 ADMIN AUTH
// =====================
Route::get('/admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');

// =====================
// ⚙️ ADMIN PANEL (protected)
// =====================
Route::middleware(['auth:admin'])->group(function () {

    // Dashboard
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Cars Management
    Route::get('/admin/cars', [AdminController::class, 'cars'])->name('admin.cars');
    Route::get('/admin/addcars', [AdminController::class, 'addcars'])->name('admin.addcars');
    Route::post('/admin/storecar', [AdminController::class, 'storeCar'])->name('admin.storecar');
    Route::get('/admin/cars/{id}/edit', [AdminController::class, 'editCar'])->name('admin.');
    Route::put('/admin/cars/{id}', [AdminController::class, 'updateCar'])->name('admin.cars.update');
    Route::delete('/admin/cars/{id}', [AdminController::class, 'destroyCar'])->name('admin.cars.destroy');


    Route::post('/admin/cars/update-availability', [AdminController::class, 'updateAvailability'])->name('admin.updateAvailability');

    // Users
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');

    // Reservations
    Route::get('/admin/reservations', [AdminController::class, 'reservations'])->name('admin.reservations');

    // Messages
    Route::get('/admin/messages', [AdminController::class, 'messages'])->name('admin.messages');
    Route::get('/admin/gestion', [AdminController::class, 'gestion'])->name('admin.gestion');
    Route::get('/admin/gestionlocation', [AdminController::class, 'gestionlocation'])->name('admin.gestionlocation');
    // Logout
    Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
});
Route::get('/admin/reservations', [ReservationController::class, 'adminIndex'])->name('admin.reservations');
// web.php
Route::post('/admin/reservations/{id}/validate', [ReservationController::class, 'validateReservation'])
     ->name('admin.reservation.validate');
Route::delete('/reservations/{id}', [ReservationController::class, 'destroy'])->name('reservations.destroy');
Route::delete('/admin/reservations/{id}', [AdminController::class, 'destroyReservation'])->name('reservations.destroy');


Route::delete('/admin/validated/{id}', [ReservationController::class, 'destroy'])->name('admin.validated.destroy');
Route::delete('/admin/reservations/cancel/{id}', [ReservationController::class, 'cancel'])->name('admin.reservations.cancel');

// =====================
// RESERVATION
// =====================
Route::post('/reservation-submit', [ReservationController::class, 'submit'])->name('reservation.submit');
Route::get('/admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::middleware(['auth:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
});
 Route::get('/admin/reservations', [ReservationController::class, 'adminIndex'])->name('admin.reservations');
    Route::post('/admin/reservations/{id}/validate', [ReservationController::class, 'validateReservation'])->name('admin.reservation.validate');

    // Validated reservations
    Route::get('/admin/gestionlocation', [ReservationController::class, 'showValidatedReservations'])->name('admin.gestionlocation');

    Route::put('/admin/validated/{id}', [ReservationController::class, 'updateValidatedReservation'])
     ->name('admin.validated.update');


     Route::middleware(['auth:admin'])->group(function () {
    Route::get('/admin/validated/print/{id}', [ReservationController::class, 'print'])
        ->name('admin.validated.print');
});

Route::post('/admin/validated/{id}/upload-images', [ReservationController::class, 'updateEtatVoiture'])
     ->name('admin.validated.upload.images');
Route::delete('/admin/validated/{id}/image/{index}', [ReservationController::class, 'deleteEtatVoitureImage'])
    ->name('admin.validated.delete.image')
    ->middleware('auth:admin');

// =====================
// CONTACT
// =====================
Route::post('/contact/submit', [ContactController::class, 'submit'])->name('contact.submit');

// Admin contacts management
Route::prefix('admin')->middleware('auth:admin')->group(function () {
    Route::get('/contacts', [ContactController::class, 'index'])->name('admin.contacts');
    Route::delete('/contacts/{id}', [ContactController::class, 'destroy'])->name('admin.contacts.destroy');
});

// Redirect default login route to admin login
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');


// =====================
// 🧾 ADMIN REGISTRATION (optional)
// =====================
Route::get('/admin/register', [AdminController::class, 'showRegisterForm'])->name('admin.register');
Route::post('/admin/register', [AdminController::class, 'register'])->name('admin.register.submit');



Route::get('/reservation/{id}/contrat', [ReservationController::class, 'showContract'])->name('reservation.contract');
Route::get('/reservation/{id}/print', [ReservationController::class, 'print'])->name('reservation.print');
Route::get('/admin/addvideo', [AdminController::class, 'showAddVideo'])->name('admin.addvideo');
Route::post('/admin/addvideo', [AdminController::class, 'storeVideo'])->name('admin.storevideo');
Route::delete('/admin/video/{id}', [AdminController::class, 'deleteVideo'])->name('admin.deletevideo');

Route::get('/reservation', [ReservationController::class, 'chooseCar'])->name('reservation.choose_car');
Route::get('/checkout', [ReservationController::class, 'checkout'])->name('checkout');
Route::get('/cars', [ReservationController::class, 'index'])->name('cars.index');
Route::post('/reservation/store', [ReservationController::class, 'submit1'])->name('reservation.storefinal');
Route::get('/admin/reservations-airport', [ReservationController::class, 'adminAirportIndex'])->name('admin.reservationsairport');