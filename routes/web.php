<?php

use App\Http\Controllers\NewController;
use Illuminate\Support\Facades\Route;

Route::get('/', [NewController::class, 'index'])->name('news.index');
Route::get('/news/create', [NewController::class, 'create'])->name('news.create');
Route::post('/news', [NewController::class, 'store'])->name('news.store');
Route::get('/news/{id}', [NewController::class, 'show'])->name('news.show');
Route::get('/news/{id}/edit', [NewController::class, 'edit'])->name('news.edit');
Route::post('/news/{id}', [NewController::class, 'update'])->name('news.update');