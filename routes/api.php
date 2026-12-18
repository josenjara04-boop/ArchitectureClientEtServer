<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CoursController;
use App\Http\Controllers\Api\CoursDescriptionController;
use App\Http\Controllers\Api\EnrollmentController;
use App\Http\Controllers\Api\EtudiantController;
use App\Http\Controllers\Api\FormateurController;
use App\Http\Controllers\Api\WebhookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::apiResource('instructors', FormateurController::class)->parameters(['instructors' => 'formateur']);
    Route::apiResource('students', EtudiantController::class)->parameters(['students' => 'etudiant']);
    Route::apiResource('courses', CoursController::class)->parameters(['courses' => 'cours']);
    Route::post('courses/{cours}/generate-description', CoursDescriptionController::class);
    Route::apiResource('enrollments', EnrollmentController::class);
});

Route::post('/webhooks/payment', [WebhookController::class, 'payment']);
