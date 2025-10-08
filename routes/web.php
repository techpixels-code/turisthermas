<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PacoteController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AdminPacoteController;
use App\Http\Controllers\AdminPostController;
use Illuminate\Support\Facades\Route;

// Rotas públicas
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/resorts', [PacoteController::class, 'index'])->name('resorts.index');
Route::get('/resorts/{slug}', [PacoteController::class, 'show'])->name('resorts.show');
Route::get('/dicas', [PostController::class, 'index'])->name('posts.index');
Route::get('/dicas/{slug}', [PostController::class, 'show'])->name('posts.show');

// Rotas de autenticação
Route::get('/dashboard', function () {
    return redirect()->route('admin.pacotes.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rotas administrativas
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::resource('pacotes', AdminPacoteController::class);
    Route::resource('posts', AdminPostController::class);
});

require __DIR__.'/auth.php';
