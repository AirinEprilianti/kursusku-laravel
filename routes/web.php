<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;


// ===================================
// HALAMAN BERANDA
// ===================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');


// ===================================
// KETERSEDIAAN KURSUS
// ===================================

Route::get('/courses/{course}/availability', function (int $course) {

    $availability = [
        1 => ['course' => 'Web Dasar', 'remaining' => 12],
        2 => ['course' => 'PHP Dasar', 'remaining' => 8],
        3 => ['course' => 'Laravel Dasar', 'remaining' => 4],
    ];

    abort_unless(isset($availability[$course]), 404);

    return response()->json($availability[$course]);

})->name('courses.availability');


// ===================================
// HALAMAN COURSES
// ===================================

Route::resource('courses', CourseController::class);


// ===================================
// HALAMAN PENDAFTARAN
// ===================================

Route::resource('enrollments', EnrollmentController::class)
    ->only(['index', 'create', 'store']);


// ===================================
// LOGIN DAN LUPA PASSWORD
// ===================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/lupa-password', [AuthController::class, 'forgot'])
        ->name('password.request');

    Route::post('/lupa-password', [AuthController::class, 'sendResetLink'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])
        ->name('password.reset');

    Route::post('/reset-password', [AuthController::class, 'reset'])
        ->name('password.update');

});


// ===================================
// HALAMAN SETELAH LOGIN
// ===================================

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/profil', [ProfileController::class, 'index'])
        ->name('profile');

    Route::put('/profil', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::put('/ganti-password', [ProfileController::class, 'changePassword'])
        ->name('password.change');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});