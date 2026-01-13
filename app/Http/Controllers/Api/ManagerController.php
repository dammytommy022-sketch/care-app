<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Task;
use App\Models\CareLog;

class ManagerController extends Controller
{
    public function task(Request $request)
    {
        $query = Task::with(['resident', 'assignedUser'])
            ->when($request->status, fn ($q) =>
                $q->where('status', $request->status)
            )
            ->when($request->assigned_to, fn ($q) =>
                $q->where('assigned_to', $request->assigned_to)
            )
            ->orderByRaw("JSON_UNQUOTE(JSON_EXTRACT(schedule_info, '$.due_date'))");


        return $query->get()->map(fn ($task) => [
            'id' => $task->id,
            'title' => $task->task_info['title'] ?? '',
            'resident' => $task->resident?->basic_info['full_name'],
            'assigned_to' => $task->assignedUser?->name,
            'status' => $task->status,
            'due_date' => $task->schedule_info['due_date'] ?? null,
            'completed_at' => $task->completed_at?->toISOString(),
        ]);
    }
}

