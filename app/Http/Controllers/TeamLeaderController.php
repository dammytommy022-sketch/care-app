<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resident;
use App\Models\CarePlan;
use App\Models\Task;
use App\Models\CareLog;
use Carbon\Carbon;

class TeamLeaderController extends Controller
{
    public function index()
    {
        $tasks = Task::where('status', 'pending')->get();

        return view('team_leader.dashboard', [
            'stats' => [
                'Active Residents' => Resident::count(),
                'Active Care Plans' => CarePlan::where('plan_info->status', 'active')->count(),
                'Pending Tasks' => $tasks->count(),
                'Overdue Tasks' => $tasks->where('due_date', '<', now())->count(),
            ],
            'todayTasks' => $tasks->where('due_date', today()),
            'reviewPlans' => CarePlan::where('review_info->review_date', '<', now())->get(),
            'logs' => CareLog::latest()->limit(10)->get(),
            'tasks' => $tasks,
        ]);
    }
}
