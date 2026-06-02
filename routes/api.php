<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Rutas públicas
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/events', [EventController::class, 'index']);

    Route::get('/events/{event}', [EventController::class, 'show']);

    // Rutas administrativas
    Route::middleware('admin')->group(function () {

        Route::get(
            '/stats',
            [EventController::class, 'stats']
        );

        Route::get(
            '/registrations',
            [RegistrationController::class, 'index']
        );

        Route::put(
            '/registrations/{registration}/attendance',
            [RegistrationController::class, 'markAttendance']
        );

        Route::post(
            '/events',
            [EventController::class, 'store']
        );

        Route::put(
            '/events/{event}',
            [EventController::class, 'update']
        );

        Route::delete(
            '/events/{event}',
            [EventController::class, 'destroy']
        );

    });

    // Rutas de inscripción
    Route::post(
        '/events/{event}/register',
        [RegistrationController::class, 'store']
    );

    Route::delete(
        '/events/{event}/register',
        [RegistrationController::class, 'destroy']
    );

});