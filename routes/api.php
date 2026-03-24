<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::resource('user',UserController::class);
Route::view('/createuser','createuser');
Route::view('/loginuser','loginuser');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
// ->middleware('auth:sanctum');
