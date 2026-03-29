<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GeneratorController;

Route::get('/', [GeneratorController::class, 'index']);
Route::post('/generate', [GeneratorController::class, 'generate']);