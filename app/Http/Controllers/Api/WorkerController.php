<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Task;
use App\Models\CareLog;

class WorkerController extends Controller
{
    //
    public function tasks()
    {
        $tasks = Task::where('assigned_to', auth()->id())
            ->orderByRaw(
                "JSON_UNQUOTE(JSON_EXTRACT(schedule_info, '$.due_date'))"
            )
            ->get()
            ->map(fn ($task) => [
                'id' => $task->id,

                // Task info
                'title' => $task->task_info['title'] ?? null,

                // Meta info
                'priority' => $task->meta_info['priority'] ?? 'normal',
                'status' => $task->status,

                // Schedule info
                'due_date' => isset($task->schedule_info['due_date'])
                    ? \Carbon\Carbon::parse(
                        $task->schedule_info['due_date']
                    )->toISOString()
                    : null,

                'due_time' => $task->schedule_info['due_time'] ?? null,

                // Optional (recommended for Worker Dashboard)
                'resident_name' => optional($task->resident)
                    ->basic_info['full_name'] ?? null,
            ]);

        return response()->json($tasks);

    }

     public function completeTask(Request $request, Task $task)
    {
        $user = $request->user();

        // 🔐 Authorization
        if ($task->assigned_to !== $user->id && $user->role !== 'admin') {
            return response()->json([
                'message' => 'You are not allowed to complete this task.'
            ], 403);
        }

        DB::transaction(function () use ($task) {
            // 🚫 Already completed
            if ($task->status === 'completed') {
                return response()->json([
                    'message' => 'Task already completed.'
                ], 422);
            }

            // 1. Complete task
            $task->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            // 2. Auto-create care log
            CareLog::create([
                'resident_id' => $task->resident_id,
                'created_by' => auth()->id(),
                'task_id' => $task->id,
                'log_info' => [
                    'description' => $task->task_info['title'] ?? 'Task completed',
                    'type' => 'task_completion',
                ],
                'meta_info' => [
                    'auto_generated' => true,
                ],
            ]);
        });

        return response()->json([
            'message' => 'Task completed successfully.',
            'task'    => $task,
        ]);
    }

    public function logs()
    {
        $logs = CareLog::with('resident')
            ->where('user_id', auth()->id())
            ->latest()
            ->limit(10)
            ->get()
            ->map(fn ($log) => [
                'id' => $log->id,
                'resident_name' =>
                    data_get($log->resident->basic_info, 'first_name') . ' ' .
                    data_get($log->resident->basic_info, 'last_name'),
                'description' => $log->description,
                'created_at' => $log->created_at->toISOString(),
            ]);

        return response()->json($logs);
    }

    

    public function storeLogs(Request $request)
    {
        $validated = $request->validate([
            'resident_id' => 'required|exists:residents,id',
            'task_id'     => 'nullable|exists:tasks,id',
            'description' => 'required|string',
            'type'        => 'nullable|string',
            'mood'        => 'nullable|string',
            'incident'    => 'boolean',
        ]);

        $log = CareLog::create([
            'resident_id' => $validated['resident_id'],
            'created_by'  => auth()->id(),

            'log_info' => [
                'description' => $validated['description'],
                'type' => $validated['type'] ?? 'general',
                'task_id' => $validated['task_id'] ?? null,
            ],

            'meta_info' => [
                'mood' => $validated['mood'] ?? null,
                'incident_flag' => $validated['incident'] ?? false,
            ],
        ]);

        return response()->json($log, 201);
    }



    public function focus()
    {
        $today = Carbon::today();

        return response()->json([
            'tasks' => Task::where('assigned_to', auth()->id())
                ->whereDate('due_date', $today)
                ->get()
                ->map(fn ($task) => [
                    'id' => $task->id,
                    'title' => $task->title,
                    'due_time' => $task->due_time,
                    'priority' => $task->priority,
                ]),

            'logs_count' => CareLog::where('user_id', auth()->id())
                ->whereDate('created_at', $today)
                ->count(),
        ]);
    }

    public function timeline()
    {
        $tasks = Task::where('assigned_to', auth()->id())
            ->get()
            ->map(fn ($t) => [
                'type' => 'task',
                'id' => $t->id,
                'title' => $t->task_info['title'] ?? null,
                'status' => $t->status,
                'date' => $t->completed_at ?? $t->created_at,
            ]);

        $logs = CareLog::where('created_by', auth()->id())
            ->get()
            ->map(fn ($l) => [
                'type' => 'log',
                'id' => $l->id,
                'description' => $l->log_info['description'] ?? null,
                'date' => $l->created_at,
            ]);

        return $tasks
            ->merge($logs)
            ->sortByDesc('date')
            ->values();
    }

}
