<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AdminController::class, 'home']) ->name(name:'admin.home');
Route::get('about', [AdminController::class, 'about'])->name(name:'admin.about');
