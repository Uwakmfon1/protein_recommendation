<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;


Route::post('login', [AuthController::class, 'login']);

Route::middleware(['auth:sanctum'])->goup(function(){
   Route::post('/logout', [AuthController::class, 'logout']);
});


