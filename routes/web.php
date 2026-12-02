<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactController; // 
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'active'])
    ->name('dashboard');

// Grupo para TODOS os usuários logados e ativos
Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rota para o PDF (Deve vir antes do resource para não confundir com o ID)
    Route::get('/contacts/export/pdf', [ContactController::class, 'exportPdf'])->name('contacts.pdf');

    // <-- 2. ADICIONE AS ROTAS DE CONTATOS AQUI:
    Route::resource('contacts', ContactController::class);
});

// Grupo EXCLUSIVO para administradores
Route::middleware(['auth', 'active', 'is_admin'])->group(function () {
    Route::get('/admin/users', [AdminController::class, 'index'])->name('admin.users');
    Route::patch('/admin/users/{user}/toggle', [AdminController::class, 'toggleStatus'])->name('admin.users.toggle');
});

require __DIR__.'/auth.php';