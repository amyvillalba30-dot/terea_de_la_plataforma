<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('products', ProductController::class);
Route::resource('categories', App\Http\Controllers\CategoryController::class);

Route::get('/admin', [App\Http\Controllers\UserAdminController::class, 'index'])->name('admin.dashboard');
