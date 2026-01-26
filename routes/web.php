<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\TeamLeaderController;
use App\Http\Controllers\WorkerController;
use App\Http\Controllers\ResidentController;


Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'show']);
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate']);
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('admin/dashboard', [AdminDashboardController::class, 'index']) ->name('admin.dashboard');
    Route::get('admin/residents', [AdminDashboardController::class, 'index']) ->name('admin.residents');
    Route::get('admin/staff', [AdminDashboardController::class, 'index']) ->name('admin.staff');
    Route::get('admin/tasks', [AdminDashboardController::class, 'index']) ->name('admin.tasks');
    Route::get('admin/profile', [AdminDashboardController::class, 'index']) ->name('profile');
});

Route::middleware(['auth', 'role:manager'])->group(function () {
    Route::get('/manager/dashboard', [ManagerController::class, 'index'])->name('manager.dashboard');
    Route::get('/manager/residents', [ManagerController::class, 'index'])->name('manager.residents');
    Route::get('manager/staff', [ManagerController::class, 'index']) ->name('manager.staff');
    Route::get('/manager/tasks', [ManagerController::class, 'index'])->name('manager.tasks');
    Route::get('/manager/residents/create', [ManagerController::class, 'index'])->name('manager.residents.create');
    Route::get('/manager/profile', [ManagerController::class, 'index'])->name('manager.profile');
});

Route::middleware(['auth', 'role:team_leader'])->group(function () {
    Route::get('/team_leader/dashboard', [TeamLeaderController::class, 'index'])->name('team_leader.dashboard');
    Route::get('/team_leader/residents', [TeamLeaderController::class, 'index'])->name('team_leader.residents');
    Route::get('/team_leader/tasks', [TeamLeaderController::class, 'index'])->name('team_leader.tasks');
    Route::get('/team_leader/residents/create', [ManagerController::class, 'index'])->name('team_leader.residents.create');
    Route::get('/team_leader/profile', [TeamLeaderController::class, 'index'])->name('team_leader.profile');
});

Route::middleware(['auth', 'role:worker']) ->prefix('worker') ->group(function () {
    Route::get('dashboard', [WorkerController::class, 'index'])->name('worker.dashboard');
    Route::get('residents', [WorkerController::class, 'index'])->name('worker.residents');
    Route::get('tasks', [WorkerController::class, 'index'])->name('worker.tasks');
    Route::get('profile', [WorkerController::class, 'index'])->name('profile');
});


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard.index'));
});
Route::middleware(['auth'])->group(function () {

    Route::middleware(['role:admin,manager,team_leader'])->group(function () {
        Route::get('/residents', [ResidentController::class, 'index'])->name('residents.index');
        Route::post('/residents', [ResidentController::class, 'store'])->name('residents.store');
        Route::put('/residents/{resident}', [ResidentController::class, 'update'])->name('residents.update');
        Route::get('/residents/{resident}/assign', [ResidentController::class, 'assign'])->name('residents.assign');
        Route::post('/residents/{resident}/assign', [ResidentController::class, 'storeAssignment']);
        Route::get('/residents/{resident}/edit', [ResidentController::class, 'edit'])->name('residents.edit');

    });
    Route::get('/residents/{resident}', [ResidentController::class, 'show']) ->name('residents.show');
});

