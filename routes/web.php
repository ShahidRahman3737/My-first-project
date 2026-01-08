<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MeasurementController;

// Public (no login required)
 Route::get('/', [AuthController::class, 'home'])->name('home');

// Login & Register
 Route::get('/login', [AuthController::class, 'home'])->name('login.form'); // form page
 Route::post('/login', [AuthController::class, 'login'])->name('login');    // submit login
 Route::post('/register', [AuthController::class, 'register'])->name('register');

// Protected (requires login)
Route::middleware(['auth.middleware'])->group(function () {
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


 });


  // Measurements

Route::get('/index', [MeasurementController::class, 'index'])->name('measurements.index');
Route::post('/store', [MeasurementController::class, 'store'])->name('measurements.store');
Route::get('/edit/{id}', [MeasurementController::class, 'edit'])->name('measurements.edit');
Route::put('/update/{id}', [MeasurementController::class, 'update'])->name('measurements.update');
Route::delete('/delete/{id}', [MeasurementController::class, 'destroy'])->name('measurements.destroy');

//show_all record
Route::get('/show_all', [MeasurementController::class, 'show_all'])->name('show_all');

