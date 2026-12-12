<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DessertController;
use App\Http\Controllers\HomeController;
use App\Models\Dessert;

// ==============================
// HALAMAN PUBLIK
// ==============================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/menu', [HomeController::class, 'menu'])
    ->name('menu');

Route::get('/tentang', [HomeController::class, 'about'])
    ->name('about');

// Detail dessert
Route::get('/dessert/{id}', [HomeController::class, 'show'])
    ->name('dessert.show');


// ==============================
// LOGIN DAN LOGOUT
// ==============================

Route::get('/login', [AuthController::class, 'login'])
    ->name('login');

Route::post('/login', [AuthController::class, 'authenticate'])
    ->name('login.authenticate');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


// ==============================
// HALAMAN KHUSUS ADMIN
// ==============================

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', function () {
        $totalDesserts = Dessert::count();

        return view('admin.dashboard', compact('totalDesserts'));
    })->name('dashboard');

    // Export PDF
    Route::get('/desserts/export-pdf', [DessertController::class, 'exportPdf'])
        ->name('desserts.exportPdf');

    // CRUD Dessert
    Route::resource('desserts', DessertController::class);

});