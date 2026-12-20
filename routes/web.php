<?php

declare(strict_types=1);

use App\Http\Controllers\ClientController;
use App\Http\Controllers\DishController;
use App\Http\Controllers\ExcelController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/orders');
Route::resource('clients', ClientController::class)->except('show');
Route::resource('dishes', DishController::class)->except('show');
Route::resource('orders', OrderController::class)->except('show');

Route::view('/excel', 'excel')->name('excel.index');
Route::get('/excel/{section}/export', [ExcelController::class, 'export'])->whereIn('section', ['clients', 'dishes', 'orders'])->name('excel.export');
Route::post('/excel/{section}/import', [ExcelController::class, 'import'])->whereIn('section', ['clients', 'dishes', 'orders'])->name('excel.import');

