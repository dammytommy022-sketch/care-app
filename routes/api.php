<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\ResidentController;
use App\Http\Controllers\Api\CarePlanController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\CareLogController;
use App\Http\Controllers\Api\WorkerController;
use App\Http\Controllers\Api\ManagerController;
use App\Models\CareLog;
use App\Models\Task;




Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
});



Route::middleware('auth:sanctum')->group(function () {
    Route::get('/residents', [ResidentController::class, 'index']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/care-plans', [CarePlanController::class, 'index']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/tasks', [TaskController::class, 'index']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/care-logs', [CareLogController::class, 'index']);
});

Route::get('/worker/tasks', [WorkerController::class, 'tasks']);
Route::get('/worker/logs', [WorkerController::class, 'logs']);
Route::get('/worker/today-focus', [WorkerController::class, 'focus']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/tasks/{task}/complete', [WorkerController::class, 'completeTask']);
    Route::post('/care-logs', [WorkerController::class, 'storeLogs']);
});
Route::middleware('auth:sanctum')->get('/worker/timeline', [WorkerController::class, 'timeline'] );

Route::get('/worker/timeline', function () {
    return CareLog::with('resident')
        ->where('created_by', auth()->id())
        ->latest()
        ->limit(20)
        ->get()
        ->map(fn ($log) => [
            'id' => $log->id,
            'resident' => $log->resident->basic_info['full_name'] ?? 'Resident',
            'description' => $log->log_info['description'],
            'time' => $log->created_at->toISOString(),
            'type' => $log->log_info['type'],
        ]);
});

Route::get('/manager/tasks/overview', function () {
    return Task::with('resident')
        ->latest()
        ->get()
        ->groupBy('status');
});

Route::get('/manager/tasks', [ManagerController::class, 'task']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/residents', [ResidentController::class, 'store']);
});

