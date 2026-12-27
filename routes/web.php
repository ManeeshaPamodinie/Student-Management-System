<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\TeacherController;


Route::get('/home', [AdminController::class, 'home']) ->name(name:'admin.home');
Route::get('about', [AdminController::class, 'about'])->name(name:'admin.about');

Route::get('/', [StudentController::class, 'create'])->name('students.create');
Route::post('/save', [StudentController::class, 'store'])->name('student.store');
Route::get('/list', [StudentController::class, 'index'])->name('student.list');

Route::get('/courses/create', [CourseController::class, 'create'])->name('course.create');
Route::post('/courses/save', [CourseController::class, 'store']) ->name(name:'course.form');
Route::get('/courses/list', [CourseController::class, 'index']) ->name(name:'course.list');

Route::get('/teachers/create', [TeacherController::class, 'create'])->name('teachers.create');
Route::post('/teachers/save', [TeacherController::class, 'store']) ->name(name:'teacher.form');
Route::get('/teachers/list', [TeacherController::class, 'index']) ->name(name:'teacher.list');