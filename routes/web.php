<?php

use App\Http\Controllers\Admin\UserManagement\UserManagementController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/', [LoginController::class, 'show']);
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.store');
    Route::get('/register', [RegistrationController::class, 'show'])->name('register');
    Route::post('/register', [RegistrationController::class, 'register'])->name('register.store');
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::view('/', 'users.admin.dashboard')->name('dashboard');
    Route::redirect('dashboard', '/admin');
    Route::resource('users', UserManagementController::class);
});

Route::middleware(['auth', 'role:coordinator'])->prefix('coordinator')->name('coordinator.')->group(function (): void {
    Route::view('/', 'users.coordinator.dashboard')->name('dashboard');
    Route::redirect('dashboard', '/coordinator');
    Route::view('myaccount', 'users.coordinator.myaccount')->name('myaccount');
});

Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function (): void {
    Route::view('/', 'users.student.dashboard')->name('dashboard');
    Route::redirect('dashboard', '/student');
    Route::view('myaccount', 'users.student.myaccount')->name('myaccount');
});

Route::middleware(['auth', 'role:instructor'])->prefix('instructor')->name('instructor.')->group(function (): void {
    Route::view('/', 'users.instructor.dashboard')->name('dashboard');
    Route::redirect('dashboard', '/instructor');
    Route::view('myaccount', 'users.instructor.myaccount')->name('myaccount');
});

Route::middleware(['auth', 'role:facilitator'])->prefix('facilitator')->name('facilitator.')->group(function (): void {
    Route::view('/', 'users.facilitator.dashboard')->name('dashboard');
    Route::redirect('dashboard', '/facilitator');
    Route::view('myaccount', 'users.facilitator.myaccount')->name('myaccount');
});
