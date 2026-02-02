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

// ==================== SCHOOL MANAGEMENT ====================
Route::prefix('v1/school')->group(function () {
    // Auth
    Route::post('/auth/register', [\App\Http\Controllers\AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::post('/auth/login', [\App\Http\Controllers\AuthController::class, 'login'])->middleware('throttle:10,1');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [\App\Http\Controllers\AuthController::class, 'logout']);

        // Student routes
        Route::prefix('student')->middleware('throttle:60,1')->group(function () {
            Route::get('/me', [\App\Http\Controllers\Student\ProfileController::class, 'me']);
            Route::get('/courses', [\App\Http\Controllers\Student\CourseController::class, 'courses']);
            Route::post('/attendance/check-in', [\App\Http\Controllers\Student\AttendanceController::class, 'checkIn']);
            Route::post('/attendance/check-out', [\App\Http\Controllers\Student\AttendanceController::class, 'checkOut']);
            Route::get('/attendance/history', [\App\Http\Controllers\Student\AttendanceController::class, 'history']);
            Route::get('/grades', [\App\Http\Controllers\Student\GradeController::class, 'grades']);
        });

        // Admin routes
        Route::prefix('admin')->middleware('admin')->group(function () {
            // Students
            Route::get('/students', [\App\Http\Controllers\Admin\StudentController::class, 'index']);
            Route::get('/students/{id}', [\App\Http\Controllers\Admin\StudentController::class, 'show']);
            Route::post('/students', [\App\Http\Controllers\Admin\StudentController::class, 'store']);
            Route::put('/students/{id}', [\App\Http\Controllers\Admin\StudentController::class, 'update']);
            Route::delete('/students/{id}', [\App\Http\Controllers\Admin\StudentController::class, 'destroy']);
            Route::post('/students/{id}/restore', [\App\Http\Controllers\Admin\StudentController::class, 'restore']);

            // Courses
            Route::get('/courses', [\App\Http\Controllers\Admin\CourseController::class, 'index']);
            Route::get('/courses/{id}', [\App\Http\Controllers\Admin\CourseController::class, 'show']);
            Route::post('/courses', [\App\Http\Controllers\Admin\CourseController::class, 'store']);
            Route::put('/courses/{id}', [\App\Http\Controllers\Admin\CourseController::class, 'update']);
            Route::delete('/courses/{id}', [\App\Http\Controllers\Admin\CourseController::class, 'destroy']);

            // Enrollments
            Route::post('/enrollments', [\App\Http\Controllers\Admin\EnrollmentController::class, 'store']);
            Route::delete('/enrollments/{id}', [\App\Http\Controllers\Admin\EnrollmentController::class, 'destroy']);

            // Grades
            Route::get('/grades', [\App\Http\Controllers\Admin\GradeController::class, 'index']);
            Route::post('/grades', [\App\Http\Controllers\Admin\GradeController::class, 'store']);
            Route::put('/grades/{id}', [\App\Http\Controllers\Admin\GradeController::class, 'update']);
            Route::delete('/grades/{id}', [\App\Http\Controllers\Admin\GradeController::class, 'destroy']);

            // Attendance
            Route::get('/attendance', [\App\Http\Controllers\Admin\AttendanceController::class, 'index']);
            Route::get('/attendance/student/{studentId}', [\App\Http\Controllers\Admin\AttendanceController::class, 'studentLogs']);
        });
    });
});
