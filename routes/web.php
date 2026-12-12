<?php

use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

// Tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');

    // Khusus dosen
    Route::middleware('role:dosen')->group(function () {
        Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
        Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
        Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])->name('courses.edit');
        Route::put('/courses/{course}', [CourseController::class, 'update'])->name('courses.update');
        Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');

        Route::resource('courses.materials', MaterialController::class)->except(['index', 'show']);
        Route::resource('courses.assignments', AssignmentController::class)->except(['index', 'show']);
        Route::put('/courses/{course}/assignments/{assignment}/submissions/{submission}', [SubmissionController::class, 'grade'])->name('submissions.grade');
    });

    // Khusus mahasiswa
    Route::middleware('role:mahasiswa')->group(function () {
        Route::post('/courses/join', [CourseController::class, 'join'])->name('courses.join');
        Route::delete('/courses/{course}/leave', [CourseController::class, 'leave'])->name('courses.leave');
        Route::post('/courses/{course}/assignments/{assignment}/submit', [SubmissionController::class, 'store'])->name('submissions.store');
    });

    // Dosen & mahasiswa
    Route::get('/courses/{course}/assignments/{assignment}/download', [AssignmentController::class, 'download'])->name('assignments.download');
    Route::get('/courses/{course}/materials/{material}/download', [MaterialController::class, 'download'])->name('materials.download');
    Route::get('/courses/{course}/assignments/{assignment}/submissions/{submission}/download', [SubmissionController::class, 'download'])->name('submissions.download');
    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
    Route::get('/courses/{course}/assignments/{assignment}', [AssignmentController::class, 'show'])->name('assignments.show');
});
