<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ProductController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::resource('courses', CourseController::class)->except(['show']);
Route::resource('products', ProductController::class)->except(['show']);