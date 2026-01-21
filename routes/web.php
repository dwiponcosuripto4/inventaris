<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Halaman register dan proses register
Route::get('/register', function () {
    return view('register');
})->name('register');
Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);


// Halaman login dan proses login
Route::get('/login', function () {
    return view('login');
})->name('login');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);

// Kelola user (hanya admin)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/users', [App\Http\Controllers\UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [App\Http\Controllers\UserController::class, 'create'])->name('users.create');
    Route::post('/users', [App\Http\Controllers\UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [App\Http\Controllers\UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [App\Http\Controllers\UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [App\Http\Controllers\UserController::class, 'destroy'])->name('users.destroy');
});

// Halaman dashboard setelah login
Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');


// Logout
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

// Resource route untuk Barang dan Inventaris
Route::resource('barangs', App\Http\Controllers\BarangController::class)->middleware('auth');
Route::resource('inventaris', App\Http\Controllers\InventarisController::class)->middleware('auth');

// Export routes
Route::get('/barangs-export', [App\Http\Controllers\BarangController::class, 'export'])
    ->middleware('auth')
    ->name('barangs.export');
Route::get('/inventaris-export', [App\Http\Controllers\InventarisController::class, 'export'])
    ->middleware('auth')
    ->name('inventaris.export');
