<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/register',[AuthController::class,'registerForm'])->name('registerform');
Route::post('/register',[AuthController::class,'register'])->name('register');


Route::get('/login',[AuthController::class,'loginForm'])->name('loginform');
Route::post('/login',[AuthController::class,'login'])->name('login');

Route::get('/logout',[AuthController::class,'logout'])->name('logout');

Route::get('/dashboard',[DashboardController::class,'dashboard'])->middleware('authcheck')->name('dashboard');