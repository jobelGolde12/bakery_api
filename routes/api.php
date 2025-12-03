<?php

use App\Http\Controllers\Api\ProfanityController;
use App\Http\Controllers\Api\ValidationController;
use App\Http\Controllers\MessageRecommendationController;
use App\Http\Controllers\MessagingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Route for messaging feature
Route::prefix('messages')->group(function () {
Route::get('/', [MessagingController::class, 'index']);
Route::post('/', [MessagingController::class, 'store']);
});

// get recommendation or suggestion message
Route::get('/message-recommendations', [MessageRecommendationController::class, 'index']);

// Profanity Filter API Routes
Route::prefix('v1/profanity')->group(function () {
    // Get all profanity words
    Route::get('/', [ProfanityController::class, 'index']);
    
    // Add a new profanity word
    Route::post('/', [ProfanityController::class, 'store']);
    
    // Check text for profanity
    Route::post('/check', [ProfanityController::class, 'check']);
    
    // Bulk check multiple texts
    Route::post('/bulk-check', [ProfanityController::class, 'bulkCheck']);
    
    // Delete a profanity word
    Route::delete('/{id}', [ProfanityController::class, 'destroy']);
});

