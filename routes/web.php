<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\AdminLoginController;
use App\Http\Controllers\admin\HomeContriller;
use App\Http\Controllers\admin\CategoryController;


Route::get('/', function () {
    return view('welcome');
});


Route::group(['prefix' => 'admin'], function () {

    // Open to everyone
    Route::get('/login', [AdminLoginController::class, 'index'])->name('admin.login');
    Route::post('/authenticate', [AdminLoginController::class, 'authenticate'])->name('admin.authenticate');

    // Signed-in admins only
    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [HomeContriller::class, 'index'])->name('admin.dashboard');
        Route::get('/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');
        Route::resource('categories', CategoryController::class);
    });
});