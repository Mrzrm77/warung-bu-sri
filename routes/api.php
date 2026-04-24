<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MenuController;

Route::get('/menus', [MenuController::class, 'index']);

Route::post('/menus', [MenuController::class, 'store']);

Route::delete('/menus/{id}', [MenuController::class, 'destroy']);