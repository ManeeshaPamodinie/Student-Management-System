<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\LoginController;


Route::get('/home', [AdminController::class, 'home']) ->name(name:'admin.home');
Route::get('about', [AdminController::class, 'about'])->name(name:'admin.about');

Route::get('/', [LoginController::class, 'login'])->name('login');
Route::post('/login-check', [LoginController::class, 'loginCheck'])->name('login.check');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::prefix('student')->group(function(){
    Route::get('/register', [StudentController::class, 'create'])->name('students.create');
    Route::post('/save', [StudentController::class, 'store'])->name('student.store');
    Route::get('/list', [StudentController::class, 'index'])->name('student.list');
    Route::get('/delete/{id}', [StudentController::class, 'delete'])->name('student.delete');
    Route::get('/edit/{id}', [StudentController::class, 'edit'])->name('student.edit');
    Route::post('/update', [StudentController::class, 'update'])->name('student.update');

    Route::middleware('auth:student')->group(function(){
        Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('students.dashboard');
    });
});


Route::get('/courses/create', [CourseController::class, 'create'])->name('course.create');
Route::post('/courses/save', [CourseController::class, 'store']) ->name(name:'course.form');
Route::get('/courses/list', [CourseController::class, 'index']) ->name(name:'course.list');
Route::get('/courses/delete/{id}', [CourseController::class, 'delete'])->name('course.delete');
Route::get('/courses/edit/{id}', [CourseController::class, 'edit'])->name('course.edit');
Route::post('/courses/update', [CourseController::class, 'update'])->name('course.update');


Route::get('/teachers/create', [TeacherController::class, 'create'])->name('teachers.create');
Route::post('/teachers/save', [TeacherController::class, 'store']) ->name(name:'teacher.form');
Route::get('/teachers/list', [TeacherController::class, 'index']) ->name(name:'teacher.list');
Route::get('/teachers/delete/{id}', [TeacherController::class, 'delete'])->name('teacher.delete');
Route::get('/teachers/edit/{id}', [TeacherController::class, 'edit'])->name('teacher.edit');
Route::post('/teachers/update', [TeacherController::class, 'update'])->name('teacher.update');