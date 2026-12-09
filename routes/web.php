<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\IsAdmin;

Route::view('/', 'home')->name('home');

Route::resource('courses', CourseController::class);
Route::resource('students', StudentController::class);
Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', function () {
    return view('dashboard', [
        'coursesCount' => \App\Models\Course::count(),
        'studentsCount' => \App\Models\Student::count(),
        'newStudents' => \App\Models\Student::whereMonth('created_at', now()->month)->count(),
        'latestStudents' => \App\Models\Student::latest()->take(5)->get(),
        'latestCourses' => \App\Models\Course::latest()->take(5)->get(),
    ]);
})->middleware(['auth', IsAdmin::class])->name('dashboard');
