<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnalysisController;
use App\Http\Controllers\MockAiController;

Route::post('/analysis', [AnalysisController::class, 'store']);
Route::post('/mock-ai', [MockAiController::class, 'analyze']);
