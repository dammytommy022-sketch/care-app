<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Resident;
use App\Models\Task;
use App\Models\CarePlan;
use App\Models\CareLog;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $tasks = Task::where('status', 'pending')->get();

        return view('admin.dashboard', [
            'stats' => [
                'residents' => Resident::count(),
                'staff' => User::where('role', 'worker')->count(),
                'managers' => User::where('role', 'manager')->count(),
                'tasks' => Task::where('status', 'pending')->count(),
                'Pending Tasks' => $tasks->count(),
                'Overdue Tasks' => $tasks->where('due_date', '<', now())->count(),
                'Care Plans' => CarePlan::count(),
            ],
            'activities' => [
                'New resident added', 
                'Task completed by staff',
                'Manager assigned a task',
            ],
            'todayTasks' => $tasks->where('due_date', today()),
            'reviewPlans' => CarePlan::where('review_info->review_date', '<', now())->get(),
            'logs' => CareLog::latest()->limit(10)->get(),
            'tasks' => $tasks,
        ]);
    }
}
