<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\TokoHebat\Buggy\RegisterController;
use App\Http\Controllers\Api\TokoHebat\Buggy\AuthController;
use App\Http\Controllers\Api\TokoHebat\Buggy\AdminController;
use App\Http\Controllers\Api\TokoHebat\Fixed\AuthController as FixedAuthController;
use App\Http\Controllers\Api\TokoHebat\Fixed\RegisterController as FixedRegisterController;
use App\Http\Controllers\Api\TokoHebat\Fixed\AdminController as FixedAdminController;

Route::get('/menus', [MenuController::class, 'index']);

Route::post('/menus', [MenuController::class, 'store']);

Route::delete('/menus/{id}', [MenuController::class, 'destroy']);

// TokoHebat
// Bug
Route::prefix('buggy')->group(function () {

    Route::post('/register', [RegisterController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->group(function () {

      Route::get('/admin/users/{id}', [AdminController::class, 'show']);
    });

    
});

// TokoHebat
// fixed

Route::prefix('fixed')->group(function () {

    Route::post('/register',[FixedRegisterController::class, 'register']);
    Route::post('/login',[FixedAuthController::class, 'login']);
    Route::middleware(['auth:sanctum','admin'])->group(function () {
        Route::get('/admin/users/{id}',[FixedAdminController::class, 'show']);
    });
});