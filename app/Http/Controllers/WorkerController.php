<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class WorkerController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Example data (replace with real queries)
        $tasks = $user->tasks()->with(['resident', 'schedule'])->get();

        $todayTasks = $tasks->filter(function ($task) {
            return $task->schedule &&
                Carbon::parse($task->schedule->due_date)->isToday();
        });

        $residents = $tasks
            ->filter(fn ($t) => $t->resident)
            ->unique('resident_id')
            ->map(fn ($t) => $t->resident);

        $timeline = $timeline = collect(); // empty collection


        return view('worker.dashboard', compact(
            'todayTasks',
            'residents',
            'timeline'
        ));
    }
}

