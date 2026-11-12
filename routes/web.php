<?php

use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

// HALAMAN UTAMA
Route::get('/', function () {
    return view('page.home');
});

// HALAMAN ABOUT
Route::get('/about', function () {
    return view('page.about');
});

// HALAMAN PROFILE MAHASISWA
Route::get('/profile', [MahasiswaController::class, 'index']);

// HALAMAN PROJECT WEBSITE
Route::get('/project', [ProjectController::class, 'index'])
    ->name('project.index');

Route::get('/project/{id}', [ProjectController::class, 'show'])
    ->name('project.show');

// LOGIN
Route::get('/login', [LoginController::class, 'index'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.store');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

// ADMIN PANEL
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    // DASHBOARD ADMIN
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('home');

    // EXPORT DATA PROJECT KE PDF
    Route::get('/projects/pdf', [AdminProjectController::class, 'cetakPdf'])
        ->name('projects.pdf');

    // CRUD PROJECT ADMIN
    Route::resource('projects', AdminProjectController::class)
        ->except(['show']);

});