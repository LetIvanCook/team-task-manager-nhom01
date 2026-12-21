<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json([
        'status' => 'OK',
        'message' => 'Team Task Manager API is running'
    ]);
});

Route::apiResource('tasks', TaskController::class);