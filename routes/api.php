<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\User;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\UserController;

// Route publik untuk register (create user)
Route::post('register', [UserController::class, 'store']);
Route::post('login', [UserController::class, 'login']);
Route::get('users', [UserController::class, 'index']);


Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('users', UserController::class);
});
