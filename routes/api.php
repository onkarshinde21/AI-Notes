<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Api\NoteController;

// Search Notes
Route::get('/notes/search', [NoteController::class, 'search']);

// Generate Summary
Route::get('/notes/{id}/summary', [NoteController::class, 'generateSummary']);

// CRUD Routes
Route::apiResource('notes', NoteController::class);

// View Available Gemini Models
Route::get('/models', function () {

    $response = Http::get(
        'https://generativelanguage.googleapis.com/v1beta/models?key=' . env('GEMINI_API_KEY')
    );

    return response()->json($response->json());
});

// Test Gemini Embedding API
Route::get('/gemini-test', function () {

    $response = Http::post(
        'https://generativelanguage.googleapis.com/v1beta/models/gemini-embedding-001:embedContent?key=' . env('GEMINI_API_KEY'),
        [
            'model' => 'models/gemini-embedding-001',
            'content' => [
                'parts' => [
                    [
                        'text' => 'Laravel is a PHP Framework'
                    ]
                ]
            ]
        ]
    );

    return response()->json($response->json());
});