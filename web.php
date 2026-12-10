<?php

use App\Http\Controllers\LaundryController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LaundryController::class, 'index'])->name('laundry.index');
Route::post('/order', [LaundryController::class, 'store'])->name('laundry.store');
Route::put('/order/{id}', [LaundryController::class, 'updateStatus'])->name('laundry.update');
Route::get('/cek-cucian', [LaundryController::class, 'tracking'])->name('laundry.tracking');
