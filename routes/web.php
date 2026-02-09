<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\NotesController;

Route::get('/notes', [NotesController::class, 'index'])->name('all');

Route::post('/notes/show', [NotesController::class, 'search'])->name('search');