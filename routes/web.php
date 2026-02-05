<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LeadController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Dashboard padrão (qualquer logado)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// Perfil (qualquer logado)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 👑 ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', function() {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/admin/leads', [LeadController::class, 'index'])->name('admin.leads');
});

// 🎟 PROMOTER
Route::middleware(['auth', 'role:promoter'])->group(function () {
    Route::get('/promoter', function() {
        return view('promoter.dashboard');
    })->name('promoter.dashboard');

    Route::post('/leads', [LeadController::class, 'store'])->name('leads.store');
});

require __DIR__.'/auth.php';
