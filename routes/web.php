<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ParticipantController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Pendaftaran publik
Route::resource('enrollments', EnrollmentController::class)
    ->only(['create', 'store']);

// Route Admin dan Operator
Route::middleware(['auth', 'role:admin,operator'])->group(function () {

    // Laporan pendaftaran
    Route::get('/enrollments', [EnrollmentController::class, 'index'])
        ->name('enrollments.index');

    // Data peserta: lihat, tambah, edit
    Route::resource('participants', ParticipantController::class)
        ->except(['destroy']);

    // Daftar kursus
    Route::get('/courses', [CourseController::class, 'index'])
        ->name('courses.index');

    // Tambah kursus
    Route::get('/courses/create', [CourseController::class, 'create'])
        ->name('courses.create');

    Route::post('/courses', [CourseController::class, 'store'])
        ->name('courses.store');

    // Detail kursus
    Route::get('/courses/{course}', [CourseController::class, 'show'])
        ->name('courses.show');

    // Edit kursus
    Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])
        ->name('courses.edit');

    Route::put('/courses/{course}', [CourseController::class, 'update'])
        ->name('courses.update');

    Route::patch('/courses/{course}', [CourseController::class, 'update']);

    // Profil
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile');
});

// Route khusus Admin
Route::middleware(['auth', 'role:admin'])->group(function () {

    // Hapus kursus
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
        ->name('courses.destroy');

    // Hapus peserta
    Route::delete('/participants/{participant}', [ParticipantController::class, 'destroy'])
        ->name('participants.destroy');

    // Pengelolaan akun Admin dan Operator
    Route::resource('users', UserController::class)
        ->except(['show']);
});

// Preview pendaftaran
Route::post('/pendaftaran/preview', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|min:3|max:100',
        'email' => 'required|email',
        'course_id' => 'required|integer',
    ]);

    $courses = [
        1 => 'Web Dasar',
        2 => 'PHP Dasar',
        3 => 'Laravel Dasar',
    ];

    $courseName = $courses[$validated['course_id']] ?? null;

    if (!$courseName) {
        return back()->withErrors([
            'course_id' => 'Pilihan kursus tidak valid.',
        ])->withInput();
    }

    return view('enrollments.preview', [
        'registration' => $validated,
        'courseName' => $courseName,
    ]);
})->name('enrollments.preview');

// Pengecekan ketersediaan kursus
Route::get('/courses/{id}/availability', function ($id) {
    $courses = [
        1 => ['name' => 'Web Dasar', 'remaining' => 15],
        2 => ['name' => 'PHP Dasar', 'remaining' => 10],
        3 => ['name' => 'Laravel Dasar', 'remaining' => 8],
    ];

    if (!isset($courses[$id])) {
        return response()->json([
            'message' => 'Kursus tidak ditemukan',
        ], 404);
    }

    return response()->json([
        'course' => $courses[$id]['name'],
        'remaining' => $courses[$id]['remaining'],
    ]);
})->name('courses.availability');

// Login
Route::get('/login', [LoginController::class, 'showLogin'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->middleware('guest')
    ->name('login.submit');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Lupa password
Route::get('/forgot-password', [PasswordResetController::class, 'showForgotPassword'])
    ->middleware('guest')
    ->name('password.request');

Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])
    ->middleware('guest')
    ->name('password.email');

// Reset password
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetPassword'])
    ->middleware('guest')
    ->name('password.reset');

Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])
    ->middleware('guest')
    ->name('password.update');
