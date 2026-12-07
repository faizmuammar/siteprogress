<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\FieldOpsController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Login & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout']);

// Halaman Terproteksi Otentikasi (Wajib Login)
Route::middleware(['auth'])->group(function () {

    Route::get('/home', [DashboardController::class, 'index'])->name('home');

    // Khusus Owner PT TCS (CRUD Proyek, Upload Dokumen & Soft Delete)
    Route::middleware(['role:owner_tcs'])->group(function () {
        Route::resource('projects', ProjectController::class)->except(['index']);
        Route::post('/projects/{id}/restore', [ProjectController::class, 'restore'])->name('projects.restore');
    });

    // Halaman Program (Bisa diakses Owner TCS & Owner Proyek)
    Route::middleware(['role:owner_tcs,owner_proyek'])->prefix('program')->name('program.')->group(function () {
        Route::get('/', [ProjectController::class, 'index'])->name('index');
        Route::get('/{category}', function ($category) {
            return view('program.detail', compact('category'));
        })->name('detail');
    });

    // Khusus PIC Lapangan (Input Absensi & Upload Foto Laporan Harian)
    Route::middleware(['role:pic_lapangan'])->group(function () {
        Route::post('/attendance/store', [FieldOpsController::class, 'storeAttendance'])->name('attendance.store');
        Route::post('/daily-report/store', [FieldOpsController::class, 'storeDailyReport'])->name('report.store');
    });

    // Aksi To-Do List (PIC Lapangan & Owner Proyek)
    Route::middleware(['role:pic_lapangan,owner_proyek'])->group(function () {
        Route::patch('/todo/{id}/toggle', [FieldOpsController::class, 'toggleTodo'])->name('todo.toggle');
        Route::delete('/todo/{id}', [FieldOpsController::class, 'deleteTodo'])->name('todo.destroy');
    });

    // Halaman Umum (Semua User Login)
    Route::get('/about', fn() => view('about'))->name('about');
    Route::get('/contact', fn() => view('contact'))->name('contact');

    Route::prefix('our-team')->name('team.')->group(function () {
        Route::get('/', fn() => view('team.index'))->name('index');
        Route::get('/{member}', fn($member) => view('team.detail', compact('member')))->name('detail');
    });
});