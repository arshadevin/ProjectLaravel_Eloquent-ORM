<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;

Route::get('/siswa', [SiswaController::class, 'index']);

Route::post('/siswa/store', [SiswaController::class, 'store']);

Route::put('/siswa/update/{id}', [SiswaController::class, 'update']);

Route::delete('/siswa/delete/{id}', [SiswaController::class, 'destroy']);

Route::post('/mass-update', [SiswaController::class, 'massUpdate']);

Route::post('/mass-delete', [SiswaController::class, 'massDelete']);

Route::post('/siswa/soft-delete/{id}', [SiswaController::class, 'softDelete']);

Route::post('/siswa/restore/{id}', [SiswaController::class, 'restore']);