<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BengkelController;

Route::get('/', [BengkelController::class, 'index'])
    ->name('bengkel.index');

Route::get('/bengkel', [BengkelController::class, 'index']);

Route::get('/bengkel/tambah', [BengkelController::class, 'create'])
    ->name('bengkel.create');

Route::post('/bengkel', [BengkelController::class, 'store'])
    ->name('bengkel.store');

Route::get('/bengkel/{id}/edit', [BengkelController::class, 'edit'])
    ->name('bengkel.edit');

Route::put('/bengkel/{id}', [BengkelController::class, 'update'])
    ->name('bengkel.update');

Route::delete('/bengkel/{id}', [BengkelController::class, 'destroy'])
    ->name('bengkel.destroy');
