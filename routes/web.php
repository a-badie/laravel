<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;

/*
Route::get('/', function () {
    return view('welcome');
});

Route::get('posts',[PostController::class,'index'])->name('posts.index');
Route::get('posts/create',[PostController::class,'create'])->name('posts.create');
Route::get('posts/{post}',[PostController::class,'show'])->name('posts.show');
Route::get('posts/{post}/edit',[PostController::class,'edit'])->name('posts.edit');
Route::post('posts', [PostController::class,'store'])->name('posts.store');
Route::put('posts/{post}', [PostController::class,'update'])->name('posts.update');
Route::delete('posts/{post}',[PostController::class,'destroy'])->name('posts.destroy');
*/
Route::get('registerShow',[RegisterController::class,'registerShow'])->name('register.show');
Route::post('registerCheck',[RegisterController::class,'registerCheck'])->name('register.check');
Route::get('register/{id}/edit', [RegisterController::class,'edit'])->name('register.edit');
Route::put('register/{id}', [RegisterController::class,'update'])->name('register.update');
Route::delete('register/{id}',[RegisterController::class,'destroy'])->name('register.destroy');
