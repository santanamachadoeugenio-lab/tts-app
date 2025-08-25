<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TtsController;

Route::get('/', fn() => redirect()->route('tts.index'));

Route::get('/tts', [TtsController::class, 'index'])->name('tts.index');
Route::post('/tts', [TtsController::class, 'generate'])->name('tts.generate');
