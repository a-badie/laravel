<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;

Route::post('/registerCheck', [RegisterController::class, 'registerCheck']);
Route::put('users/{data}', [RegisterController::class,'update'])->name('register.update');
Route::delete('/users/{id}', [RegisterController::class, 'destroy'])->name('register.destroy');
