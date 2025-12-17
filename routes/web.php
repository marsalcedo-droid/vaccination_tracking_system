<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HealthWorkerController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\VaccinationController;
use App\Http\Controllers\DoctorController; 
use App\Http\Controllers\BatchController;
use App\Http\Controllers\VaccineController;
use App\Http\Controllers\DashboardController;

Route::get('register', [RegisterController::class, 'showForm'])->name('register');
Route::post('register', [RegisterController::class, 'register'])->name('register.store');

Route::get('login', [LoginController::class, 'showForm'])->name('login');
Route::post('login', [LoginController::class, 'login'])->name('login.store');
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('health-workers', HealthWorkerController::class);
    Route::resource('reminders', ReminderController::class);
    Route::resource('vaccinations', VaccinationController::class);
    Route::resource('doctors', DoctorController::class); 
});
Route::middleware('auth')->group(function () { Route::resource('batches', BatchController::class); });
Route::middleware('auth')->group(function () { Route::resource('vaccines', VaccineController::class); });
Route::middleware('auth')->get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
