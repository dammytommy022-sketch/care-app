<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resident;
use App\Models\Task;

class TaskController extends Controller
{
    public function index()
    {
        $tasks     = Task::with('resident', 'assignedTo')->orderBy('created_at', 'desc')->get();
        $residents = Resident::all();
        return view('task.index', compact('tasks', 'residents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'resident_id' => 'nullable|exists:residents,id',
            'title'       => 'required|string',
            'description' => 'nullable|string',
            'due_date'    => 'nullable|date',
            'due_time'    => 'nullable|string',
            'priority'    => 'required|string',
        ]);

        Task::create([
            'resident_id'   => $validated['resident_id'] ?? null,
            'assigned_to'   => auth()->id(),
            'status'        => 'pending',
            'task_info'     => [
                'title'       => $validated['title'],
                'description' => $validated['description'] ?? null,
            ],
            'schedule_info' => [
                'due_date' => $validated['due_date'] ?? null,
                'due_time' => $validated['due_time'] ?? null,
            ],
            'meta_info'     => [
                'priority'   => $validated['priority'],
                'created_by' => auth()->user()->name,
            ],
        ]);

        return back()->with('success', 'Task created successfully');
    }

    public function complete(Task $task)
    {
        $task->update([
            'status'       => 'completed',
            'completed_at' => now(),
            'meta_info'    => array_merge($task->meta_info ?? [], [
                'completed_by' => auth()->user()->name,
            ]),
        ]);

        return back()->with('success', 'Task marked as completed');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return back()->with('success', 'Task deleted');
    }

}