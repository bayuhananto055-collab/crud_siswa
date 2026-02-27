<?php

use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

// Menampilkan data siswa (Read)
Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');

// Form tambah siswa
Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');

// Menyimpan data siswa baru (Create)
Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');

// Form edit siswa
Route::get('/siswa/{id}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');

// Memperbarui data siswa (Update)
Route::put('/siswa/{id}', [SiswaController::class, 'update'])->name('siswa.update');

// Menghapus data siswa (Delete)
Route::delete('/siswa/{id}', [SiswaController::class, 'destroy'])->name('siswa.destroy');