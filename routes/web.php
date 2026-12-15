<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Enduser\EnduserController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Procurement\ProcurementController;
use Illuminate\Support\Facades\Route;



Route::get('/', [LandingController::class, 'index']);
Route::get('/admin', [AdminController::class, 'index']);
Route::get('/enduser', [EnduserController::class, 'index']);
Route::get('/procurement', [ProcurementController::class, 'index']);


Route::view('/register', 'auth.register')->middleware('guest')->name('register');
Route::view('/login', 'auth.signin')->middleware('guest')->name('login');


// Admin

