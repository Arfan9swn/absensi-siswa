<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\StudentRegisterController;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MajorController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => redirect()->route('login'));
Route::get('welcome', fn () => inertia('Welcome'))->name('welcome');

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->middleware('throttle:5,1');
    Route::get('register/siswa', [StudentRegisterController::class, 'create'])->name('register.siswa');
    Route::post('register/siswa', [StudentRegisterController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    Route::middleware('role:admin,guru')->get('schedules', [ScheduleController::class, 'index'])->name('schedules.index');

    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('guru/dashboard', [DashboardController::class, 'index'])->name('guru.dashboard');
    Route::get('siswa/dashboard', [DashboardController::class, 'index'])->name('siswa.dashboard');

    // Admin only routes
    Route::middleware('role:admin')->group(function () {
        Route::resource('majors', MajorController::class);
        Route::resource('classes', ClassController::class);
        Route::resource('teachers', TeacherController::class);
        Route::resource('subjects', SubjectController::class);
        Route::resource('schedules', ScheduleController::class)->except(['index']);
    });

    // Students: admin + guru can view and create; admin only can update/delete
    Route::middleware('role:admin,guru')->group(function () {
        Route::get('students', [StudentController::class, 'index'])->name('students.index');
        Route::get('students/create', [StudentController::class, 'create'])->name('students.create');
        Route::post('students', [StudentController::class, 'store'])->name('students.store');
        Route::get('students/{student}', [StudentController::class, 'show'])->name('students.show');
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('students', StudentController::class)->except(['index', 'show', 'create', 'store']);
    });

    // Attendance routes (guru, admin)
    Route::middleware('role:admin,guru')->group(function () {
        Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('attendance/{schedule}/create', [AttendanceController::class, 'create'])->name('attendance.create');
        Route::post('attendance/{schedule}', [AttendanceController::class, 'store'])->name('attendance.store');
        Route::get('attendance/{schedule}/edit', [AttendanceController::class, 'edit'])->name('attendance.edit');
        Route::get('attendance/recap', [AttendanceController::class, 'recap'])->name('attendance.recap');
    });

    // Student attendance history
    Route::middleware('role:siswa')->group(function () {
        Route::get('attendance/history', [AttendanceController::class, 'studentHistory'])->name('attendance.history');
    });
});
