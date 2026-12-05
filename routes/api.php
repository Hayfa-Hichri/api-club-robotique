<?php

use App\Http\Controllers\Api\AtelierController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CompetenceController;
use App\Http\Controllers\Api\NiveauController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::name('api.')->group(function () {
    Route::post('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/login', [AuthController::class, 'login'])->name('login');

    Route::apiResource('ateliers', AtelierController::class)->only(['index', 'show']);
    Route::apiResource('niveaux', NiveauController::class)->only(['index', 'show']);
    Route::get('/competences', [CompetenceController::class, 'index'])->name('competences.index');
    Route::get('/competences/{competence}', [CompetenceController::class, 'show'])->name('competences.show');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::apiResource('ateliers', AtelierController::class)->except(['index', 'show']);
    });
});