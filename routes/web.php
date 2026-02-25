<?php

use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/crud', [SiswaController::class, 'index']);
route::get('/crud/tambah', [SiswaController::class, 'tambah']);
route::post('crud/store', [SiswaController::class, 'store']);
route::get('/crud/edit/{id}', [SiswaController::class, 'edit']);
route::post('/crud/update', [SiswaController::class, 'update']);
route::get('/crud/hapus/{id}', [SiswaController::class, 'hapus']);