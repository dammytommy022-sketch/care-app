<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\TeamLeaderController;
use App\Http\Controllers\WorkerController;
use App\Http\Controllers\ResidentController;
use App\Http\Controllers\CarePlanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\CareLogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\BuildingController;


/*
|--------------------------------------------------------------------------
| GUEST ROUTES
|--------------------------------------------------------------------------
*/


Route::middleware('guest')->group(function () {

    Route::view('/', 'app')->name('login');
    Route::post('/authenticate', [LoginController::class, 'authenticate'])->name('authenticate');

});


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/residents', [AdminDashboardController::class, 'index'])->name('residents');
        Route::get('/staff', [StaffController::class, 'index'])->name('staff');
        Route::post('/invite', [StaffController::class, 'invite'])->name('invite');
        Route::put('/staff/{user}', [StaffController::class, 'update'])->name('staff.update');

        Route::get('/tasks', [TaskController::class, 'index'])->name('tasks');
        Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
        Route::patch('/tasks/{task}/complete', [TaskController::class, 'complete'])->name('tasks.complete');
        Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
        Route::get('/building', [BuildingController::class, 'index'])->name('building');
        Route::post('/buildings', [BuildingController::class, 'store'])->name('buildings.store');
        Route::put('/buildings/{building}', [BuildingController::class, 'update'])->name('buildings.update');
        Route::delete('/buildings/{building}', [BuildingController::class, 'destroy'])->name('buildings.destroy');
        Route::post('/buildings/{building}/assignments', [BuildingController::class, 'assignStaff'])->name('buildings.assignments.store');
        Route::delete('/buildings/{building}/assignments/{assignment}', [BuildingController::class, 'removeStaff'])->name('buildings.assignments.destroy');
        Route::patch('/buildings/{building}/residents/{resident}/assign', [BuildingController::class, 'assignResident'])->name('buildings.residents.assign');
        Route::patch('/buildings/{building}/residents/{resident}/remove', [BuildingController::class, 'removeResident'])->name('buildings.residents.remove');

    });

/*
|--------------------------------------------------------------------------
| MANAGER ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:manager'])
    ->prefix('manager')
    ->name('manager.')
    ->group(function () {

        Route::get('/dashboard', [ManagerController::class, 'index'])->name('dashboard');
        Route::get('/residents', [ManagerController::class, 'index'])->name('residents');
        Route::get('/staff', [ManagerController::class, 'index'])->name('staff');
        Route::get('/tasks', [ManagerController::class, 'index'])->name('tasks');
        Route::get('/residents/create', [ManagerController::class, 'index'])->name('residents.create');

    });

/*
|--------------------------------------------------------------------------
| TEAM LEADER ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:team_leader'])
    ->prefix('team_leader')
    ->name('team_leader.')
    ->group(function () {

        Route::get('/dashboard', [TeamLeaderController::class, 'index'])->name('dashboard');
        Route::get('/residents', [TeamLeaderController::class, 'index'])->name('residents');
        Route::get('/tasks', [TeamLeaderController::class, 'index'])->name('tasks');
        Route::get('/residents/create', [TeamLeaderController::class, 'index'])->name('residents.create');

    });

/*
|--------------------------------------------------------------------------
| WORKER ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:worker'])
    ->prefix('worker')
    ->name('worker.')
    ->group(function () {

        Route::get('/dashboard', [WorkerController::class, 'index'])->name('dashboard');
        Route::get('/residents', [WorkerController::class, 'index'])->name('residents');
        Route::get('/tasks', [WorkerController::class, 'index'])->name('tasks');

    });

    
/*
|--------------------------------------------------------------------------
| SHARED RESIDENT ROUTES (Admin, Manager, Team Leader)
|--------------------------------------------------------------------------
*/


Route::middleware(['auth', 'role:admin,manager,team_leader'])
    ->prefix('residents')
    ->name('residents.')
    ->group(function () {

        Route::get('/', [ResidentController::class, 'index'])->name('index');
        Route::post('/', [ResidentController::class, 'store'])->name('store');
        Route::put('/{resident}', [ResidentController::class, 'update'])->name('update');
        Route::get('/{resident}/edit', [ResidentController::class, 'edit'])->name('edit');

        Route::get('/{resident}/assign', [ResidentController::class, 'assign'])->name('assign');
        Route::post('/{resident}/assign', [ResidentController::class, 'storeAssignment'])->name('assign.store');

        // Care Plans
        Route::post('/{resident}/careplans', [CarePlanController::class, 'store'])->name('careplans.store');
        Route::put('/{resident}/careplans/{careplan}', [CarePlanController::class, 'update'])->name('careplans.update');
        Route::delete('/{resident}/careplans/{careplan}', [CarePlanController::class, 'destroy'])->name('careplans.destroy');

        // Activities
        Route::post('/{resident}/activities', [ActivityController::class, 'store'])->name('activities.store');
        Route::delete('/{resident}/activities/{activity}', [ActivityController::class, 'destroy'])->name('activities.destroy');
    
        // Care Logs
        Route::post('/{resident}/carelogs', [CareLogController::class, 'store'])->name('carelogs.store');
        Route::delete('/{resident}/carelogs/{carelog}', [CareLogController::class, 'destroy'])->name('carelogs.destroy');
    });


Route::middleware(['auth'])
    ->get('/residents/{resident}', [ResidentController::class, 'show'])
    ->name('residents.show');


Route::middleware('auth')->group(function () {
    //Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::get('/staff/complete-profile/{user}', 
    [StaffController::class, 'showCompleteProfile']
)->name('staff.complete.profile')
->middleware('signed');


Route::middleware(['auth'])->group(function () {
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::patch('/tasks/{task}/complete', [TaskController::class, 'complete'])->name('tasks.complete');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
});

/*
|--------------------------------------------------------------------------
| FALLBACK ROUTE
|--------------------------------------------------------------------------
| Any unknown URL redirects:
| - Logged in → dashboard
| - Not logged in → login
|--------------------------------------------------------------------------
*/

Route::fallback(function () {

    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $role = auth()->user()->role;

    return match ($role) {
        'admin' => redirect()->route('admin.dashboard'),
        'manager' => redirect()->route('manager.dashboard'),
        'team_leader' => redirect()->route('team_leader.dashboard'),
        'worker' => redirect()->route('worker.dashboard'),
        default => redirect()->route('login'),
    };

});

