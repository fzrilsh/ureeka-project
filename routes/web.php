<?php

use App\Http\Controllers\AchievementController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);
Route::get('/achievements', [AchievementController::class, 'index'])->name('achievements.index');