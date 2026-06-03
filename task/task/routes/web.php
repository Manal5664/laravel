<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/about',[UserController::class,'about']);
Route::get('/about',[UserController::class,'services']);

Route::get('/about',[UserController::class,'index']);





