<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TodoController;

// Halaman awal redirect ke login
Route::get('/', function () {
    return redirect('/login');
});

// Guest (Belum Login)
Route::middleware('guest')->group(function() {
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Auth (Sudah Login)
Route::middleware('auth')->group(function() {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::get('/dashboard', [TodoController::class, 'index'])->name('dashboard');
    Route::post('/todos', [TodoController::class, 'store'])->name('todos.store');
    Route::patch('/todos/{todo}', [TodoController::class, 'update'])->name('todos.update'); // Untuk tandai tugas
    Route::delete('/todos/{todo}', [TodoController::class, 'destroy'])->name('todos.destroy'); // Untuk hapus
    // Contoh Route
Route::get('/todos/{todo}', [TodoController::class, 'show'])->name('todos.show');
});