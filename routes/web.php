<?php

use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

// LOGIN
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'actionLogin'])->name('action.login');
Route::post('/logout', [LoginController::class, 'actionLogout'])->name('logout');

// HOME
Route::get('/', function () {
    return view('page.home');
});

// PROFILE
Route::get('/profile', [MahasiswaController::class, 'index']);

// PROJECT PUBLIC
Route::get('/project', [ProjectController::class, 'index'])->name('project.index');
Route::get('/project/{id}', [ProjectController::class, 'show'])->name('project.show');

// ABOUT
Route::get('/about', function () {
    return view('page.about');
});

// ADMIN
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/', function () {
        return view('admin.home');
    })->name('home');

    // =========================
    // CRUD USERS
    // =========================

    // Menampilkan halaman users
    Route::get('/users', [UserController::class, 'adminIndex'])
        ->name('users.index');

    // Mengambil data users
    Route::get('/users/data', [UserController::class, 'adminData'])
        ->name('users.data');

    // Menambahkan user
    Route::post('/users', [UserController::class, 'store'])
        ->name('users.store');

    // Mengedit user
    Route::put('/users/{id}', [UserController::class, 'update'])
        ->name('users.update');

    // Menghapus user
    Route::delete('/users/{id}', [UserController::class, 'destroy'])
        ->name('users.destroy');


    // =========================
    // PDF PROJECT
    // =========================

    Route::get('/projects/pdf', [AdminProjectController::class, 'exportPdf'])
        ->name('projects.pdf');

    Route::get('/projects/{id}/pdf', [AdminProjectController::class, 'exportPdfById'])
        ->name('projects.pdf.single');


    // =========================
    // CRUD PROJECT
    // =========================

    Route::resource('projects', AdminProjectController::class);

});