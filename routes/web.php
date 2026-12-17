<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/menu', [MenuController::class, 'index'])->name('menus.index');
Route::resource('pesanan', OrderController::class)
    ->only(['index', 'create', 'store', 'show', 'destroy'])
    ->parameters(['pesanan' => 'order'])
    ->names('orders');
