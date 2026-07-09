<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'login');
Route::view('/login', 'login')->name('login');
Route::view('/admin', 'users.admin.dashboard')->name('admin.dashboard');
Route::redirect('/admin/dashboard', '/admin');
Route::view('/coordinator', 'users.coordinator.dashboard')->name('coordinator.dashboard');
Route::redirect('/coordinator/dashboard', '/coordinator');
Route::view('/coordinator/myaccount', 'users.coordinator.myaccount')->name('coordinator.myaccount');
Route::view('/student', 'users.student.dashboard')->name('student.dashboard');
Route::redirect('/student/dashboard', '/student');
Route::view('/student/myaccount', 'users.student.myaccount')->name('student.myaccount');
Route::view('/instructor', 'users.instructor.dashboard')->name('instructor.dashboard');
Route::redirect('/instructor/dashboard', '/instructor');
Route::view('/instructor/myaccount', 'users.instructor.myaccount')->name('instructor.myaccount');
Route::view('/facilitator', 'users.facilitator.dashboard')->name('facilitator.dashboard');
Route::redirect('/facilitator/dashboard', '/facilitator');
Route::view('/facilitator/myaccount', 'users.facilitator.myaccount')->name('facilitator.myaccount');
