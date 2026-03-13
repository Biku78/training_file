<?php

use App\Http\Controllers\TitleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [TitleController::class, 'login']);
Route::post('/register', [TitleController::class, 'register']);
Route::post('/task-store', [TitleController::class, 'taskStore']);
Route::get('/task-get', [TitleController::class, 'taskGet']);
Route::delete("/delete/{id}", [TitleController::class, 'taskDelete']);
Route::put('/task-update/{id}', [TitleController::class, 'taskUpdate']);
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });


    Route::post('/logout', [TitleController::class, 'logout']);
});

Route::get('/test-demo', [TitleController::class, 'getProcessMessage']);