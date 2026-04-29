<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\AnggotaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Root redirect
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'petugas'
            ? redirect()->route('petugas.dashboard')
            : redirect()->route('anggota.dashboard');
    }
    return redirect()->route('login');
});

/* ─── Auth ─────────────────────────────────────────── */
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

/* ─── Petugas (Staff) ───────────────────────────────── */
Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [PetugasController::class, 'dashboard'])->name('dashboard');

    // CRUD Buku
    Route::resource('bukus', BukuController::class);

    // CRUD User (manual routes agar namespace konsisten)
    Route::get('/users',            [PetugasController::class, 'indexUser'])->name('users.index');
    Route::get('/users/create',     [PetugasController::class, 'createUser'])->name('users.create');
    Route::post('/users',           [PetugasController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}/edit',[PetugasController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}',     [PetugasController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}',  [PetugasController::class, 'destroyUser'])->name('users.destroy');
});

/* ─── Anggota (Member) ──────────────────────────────── */
Route::middleware(['auth', 'role:anggota'])->prefix('anggota')->name('anggota.')->group(function () {
    Route::get('/dashboard', [AnggotaController::class, 'dashboard'])->name('dashboard');
});
