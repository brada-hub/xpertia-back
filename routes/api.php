<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\PersonnelController;
use App\Http\Controllers\Api\ProjectController;

// Public routes
Route::post('/contacts', [ContactController::class, 'store']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Dashboard
    Route::get('/dashboard/summary', [\App\Http\Controllers\Api\DashboardController::class, 'getSummary']);

    // Contacts management
    Route::get('/admin-contacts', [ContactController::class, 'index']);
    Route::get('/admin-contacts/export', [ContactController::class, 'export']);
    Route::apiResource('contacts', ContactController::class)->except(['store']);

    // Clients, Personnel, Projects
    Route::apiResource('clients', ClientController::class);
    Route::apiResource('personnel', PersonnelController::class);
    Route::apiResource('projects', ProjectController::class);
});
