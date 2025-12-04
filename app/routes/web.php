<?php

use App\Http\Controllers\ActorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ActorController::class, 'index'])->name('actor.form');
Route::post('/actor/submit', [ActorController::class, 'store'])->name('actor.store');
Route::get('/submissions', [ActorController::class, 'submissions'])->name('submissions');
