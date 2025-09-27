<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PhaseController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\ReponseController;
use App\Http\Controllers\StatsController;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::apiResource('phases', PhaseController::class);
Route::apiResource('themes', ThemeController::class);
Route::apiResource('questions', QuestionController::class);
Route::apiResource('Reponses', ReponseController::class);

Route::middleware('auth:sanctum')->group(function() {

    Route::post('user-responses', [ReponseController::class, 'submitResponse']);
    Route::get('users/{user}/points', [StatsController::class, 'userPoints']);
    Route::get('themes/{theme}/stats', [StatsController::class, 'themeStats']);
    Route::get('phases/{phase}/stats', [StatsController::class, 'phaseStats']);
    Route::get('leaderboard', [StatsController::class, 'leaderboard']);
    Route::post('logout', [AuthController::class, 'logout']);
});
