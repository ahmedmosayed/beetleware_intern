<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ==================== AUTHENTICATION ====================
// Public auth endpoints (no auth required)
Route::post('/register', [\App\Http\Controllers\Api\AuthController::class, 'register']);
Route::post('/login', [\App\Http\Controllers\Api\AuthController::class, 'login']);

// Protected auth endpoints (requires auth)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [\App\Http\Controllers\Api\AuthController::class, 'logout']);
    Route::get('/me', [\App\Http\Controllers\Api\AuthController::class, 'me']);
});

// ==================== API V1 ====================
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    // Projects
    Route::apiResource('projects', \App\Http\Controllers\Api\V1\ProjectController::class);
    Route::post('projects/{id}/archive', [\App\Http\Controllers\Api\V1\ProjectController::class, 'archive']);

    // Tasks
    Route::apiResource('projects.tasks', \App\Http\Controllers\Api\V1\TaskController::class)->only(['index', 'store', 'show', 'update', 'destroy']);
    Route::post('projects/{projectId}/tasks/{taskId}/change-status', [\App\Http\Controllers\Api\V1\TaskController::class, 'changeStatus']);

    // Comments
    Route::apiResource('projects.tasks.comments', \App\Http\Controllers\Api\V1\CommentController::class)->only(['index', 'store', 'show', 'update', 'destroy']);

    // Tags
    Route::apiResource('tags', \App\Http\Controllers\Api\V1\TagController::class);
    Route::post('tasks/{taskId}/tags/attach', [\App\Http\Controllers\Api\V1\TagController::class, 'attachToTask']);
    Route::post('tasks/{taskId}/tags/{tagId}/detach', [\App\Http\Controllers\Api\V1\TagController::class, 'detachFromTask']);
});

// ==================== API V2 (CLEAN ARCHITECTURE) ====================
Route::prefix('v2')->middleware('auth:sanctum')->group(function () {
    // Projects
    Route::apiResource('projects', \App\Http\Controllers\Api\V2\ProjectController::class);
    Route::post('projects/{id}/archive', [\App\Http\Controllers\Api\V2\ProjectController::class, 'archive']);

    // Tasks
    Route::prefix('projects/{projectId}/tasks')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\V2\TaskController::class, 'index']);
        Route::post('/', [\App\Http\Controllers\Api\V2\TaskController::class, 'store']);
        Route::get('{taskId}', [\App\Http\Controllers\Api\V2\TaskController::class, 'show']);
        Route::put('{taskId}', [\App\Http\Controllers\Api\V2\TaskController::class, 'update']);
        Route::delete('{taskId}', [\App\Http\Controllers\Api\V2\TaskController::class, 'destroy']);
        Route::post('{taskId}/change-status', [\App\Http\Controllers\Api\V2\TaskController::class, 'changeStatus']);
    });

    // Comments
    Route::prefix('projects/{projectId}/tasks/{taskId}/comments')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\V2\CommentController::class, 'index']);
        Route::post('/', [\App\Http\Controllers\Api\V2\CommentController::class, 'store']);
        Route::get('{commentId}', [\App\Http\Controllers\Api\V2\CommentController::class, 'show']);
        Route::put('{commentId}', [\App\Http\Controllers\Api\V2\CommentController::class, 'update']);
        Route::delete('{commentId}', [\App\Http\Controllers\Api\V2\CommentController::class, 'destroy']);
    });

    // Tags
    Route::apiResource('tags', \App\Http\Controllers\Api\V2\TagController::class);
    Route::post('tasks/{taskId}/tags/attach', [\App\Http\Controllers\Api\V2\TagController::class, 'attachToTask']);
    Route::post('tasks/{taskId}/tags/{tagId}/detach', [\App\Http\Controllers\Api\V2\TagController::class, 'detachFromTask']);
});
