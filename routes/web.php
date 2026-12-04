<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicRegistrationController;
use App\Http\Controllers\StaffController;


// ===================================
// HALAMAN BERANDA (PUBLIC)
// ===================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');


// ===================================
// KETERSEDIAAN KURSUS (PUBLIC)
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
// PENDAFTARAN PUBLIC (TANPA LOGIN)
// ===================================

Route::get('/pendaftaran-public',
    [PublicRegistrationController::class, 'create']
)->name('public-registration.create');

Route::post('/pendaftaran-public',
    [PublicRegistrationController::class, 'store']
)->name('public-registration.store');


// ===================================
// HALAMAN SETELAH LOGIN
// ADMIN DAN OPERATOR
// ===================================

Route::middleware(['auth', 'role:admin,operator'])->group(function () {

    // ===================================
    // DASHBOARD
    // ===================================

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // ===================================
    // PROFIL PRIBADI
    // ===================================

    Route::get('/profil', [ProfileController::class, 'index'])
        ->name('profile');

    Route::put('/profil', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::put('/ganti-password', [ProfileController::class, 'changePassword'])
        ->name('password.change');


    // ===================================
    // LOGOUT
    // ===================================

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // ===================================
    // KELOLA COURSE
    // ADMIN DAN OPERATOR
    // ===================================

    Route::resource('courses', CourseController::class)
        ->except(['destroy']);


    // HAPUS COURSE KHUSUS ADMIN

    Route::delete('/courses/{course}',
        [CourseController::class, 'destroy']
    )->middleware('role:admin')
     ->name('courses.destroy');


    // ===================================
    // KELOLA PARTICIPANT
    // ADMIN DAN OPERATOR
    // ===================================

    Route::resource('participants', ParticipantController::class)
        ->except(['destroy', 'show']);


    // HAPUS PARTICIPANT KHUSUS ADMIN

    Route::delete('/participants/{participant}',
        [ParticipantController::class, 'destroy']
    )->middleware('role:admin')
     ->name('participants.destroy');


    // ===================================
    // ENROLLMENT STAFF
    // ADMIN DAN OPERATOR
    // ===================================

    Route::resource('enrollments', EnrollmentController::class)
        ->only(['index', 'create', 'store']);


    // ===================================
    // AKUN STAFF
    // KHUSUS ADMIN
    // ===================================

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('staff.')
        ->group(function () {

            // Daftar akun staff
            Route::get('/users', [StaffController::class, 'index'])
                ->name('index');

            // Form tambah akun
            Route::get('/users/create', [StaffController::class, 'create'])
                ->name('create');

            // Simpan akun baru
            Route::post('/users', [StaffController::class, 'store'])
                ->name('store');

            // Form edit akun
            Route::get('/users/{staff}/edit', [StaffController::class, 'edit'])
                ->name('edit');

            // Update akun
            Route::put('/users/{staff}', [StaffController::class, 'update'])
                ->name('update');

            // Aktifkan / nonaktifkan akun
            Route::patch('/users/{staff}/toggle-status',
                [StaffController::class, 'toggleStatus']
            )->name('toggle-status');

        });

});
