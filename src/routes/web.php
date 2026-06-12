<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LectureController;

Route::get('/', [LectureController::class, 'index'])->name('lectures.index');
Route::get('/lectures/{slug}', [LectureController::class, 'show'])->name('lectures.show');
