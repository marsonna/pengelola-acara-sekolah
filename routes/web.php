<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AcaraController;

Route::get('/acara', [AcaraController::class, 'index']);
Route::get('/acara/tambah', [AcaraController::class, 'tambah']);
Route::post('simpan', [AcaraController::class, 'simpan']);
Route::get('/acara/{id}/ubah', [AcaraController::class, 'ubah']);
Route::post('/acara/{id}/perbarui', [AcaraController::class, 'perbarui']);
Route::post('acara/{id}/hapus', [AcaraController::class, 'hapus']);
