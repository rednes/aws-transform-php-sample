<?php

use App\Http\Controllers\WikiController;
use Illuminate\Support\Facades\Route;

// Root route - displays wiki page list
Route::get('/', [WikiController::class, 'index'])->name('wiki.index');

// Wiki routes
Route::get('/wiki', [WikiController::class, 'index'])->name('wiki.list');
Route::get('/wiki/view/{id}', [WikiController::class, 'view'])->name('wiki.view');
Route::get('/wiki/create', [WikiController::class, 'create'])->name('wiki.create');
Route::post('/wiki/create', [WikiController::class, 'store'])->name('wiki.store');
Route::get('/wiki/edit/{id}', [WikiController::class, 'edit'])->name('wiki.edit');
Route::post('/wiki/edit/{id}', [WikiController::class, 'update'])->name('wiki.update');
Route::get('/wiki/delete/{id}', [WikiController::class, 'destroy'])->name('wiki.destroy');

