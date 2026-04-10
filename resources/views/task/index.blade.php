@extends('layouts.app')

@section('content')

@php
    use Carbon\Carbon;

    $today    = Carbon::today();
    $tomorrow = Carbon::tomorrow();

    // Group tasks by date bucket
    // Change these in the @php block at the top
    $overdue = $tasks->filter(fn($t) =>
        !empty($t->schedule_info['due_date'])
        && Carbon::parse($t->schedule_info['due_date'])->isPast()
        && !Carbon::parse($t->schedule_info['due_date'])->isToday()
        && $t->status === 'pending'
    );

    $todayTasks = $tasks->filter(fn($t) =>
        !empty($t->schedule_info['due_date'])
        && Carbon::parse($t->schedule_info['due_date'])->isToday()
    );

    $tomorrowTasks = $tasks->filter(fn($t) =>
        !empty($t->schedule_info['due_date'])
        && Carbon::parse($t->schedule_info['due_date'])->isTomorrow()
    );

    $upcoming = $tasks->filter(fn($t) =>
        !empty($t->schedule_info['due_date'])
        && Carbon::parse($t->schedule_info['due_date'])->isAfter($tomorrow)
    );

    $completed = $tasks->filter(fn($t) => $t->status === 'completed');

    $priorityColors = [
        'low'      => 'bg-slate-100 text-slate-600',
        'medium'   => 'bg-yellow-100 text-yellow-700',
        'high'     => 'bg-red-100 text-red-600',
        'critical' => 'bg-red-600 text-white',
    ];

    $statusColors = [
        'pending'    => 'bg-amber-100 text-amber-700',
        'completed'  => 'bg-green-100 text-green-700',
        'cancelled'  => 'bg-slate-100 text-slate-500',
    ];
@endphp

<div
    x-data="taskManager()"
    class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-50"
>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show"
                class="mb-6 p-4 rounded-lg bg-green-50 border border-green-200 text-green-800 flex justify-between items-center">
                <span>{{ session('success') }}</span>
                <button @click="show = false" class="text-green-600 hover:text-green-900">✕</button>
            </div>
        @endif

        {{-- HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Tasks</h1>
                <p class="text-slate-500 mt-1">Manage care tasks and schedules</p>
            </div>
            <button
                @click="showAddTask = true"
                class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-lg shadow transition hover:scale-105 active:scale-95"
            >
                <i class="fas fa-plus text-sm"></i>
                Add Task
            </button>
        </div>

        {{-- FILTERS --}}
        <div class="bg-white rounded-xl border border-slate-100 p-4 mb-6 shadow-sm">
            <div class="flex flex-col sm:flex-row gap-4">

                {{-- Search --}}
                <div class="relative flex-1">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                    <input
                        type="text"
                        x-model="search"
                        placeholder="Search tasks..."
                        class="w-full pl-10 pr-4 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                </div>

                {{-- Status Tabs --}}
                <div class="flex bg-slate-100 p-1 rounded-lg gap-1">
                    <button
                        @click="statusFilter = 'pending'"
                        class="px-3 py-1.5 text-sm rounded-md transition"
                        :class="statusFilter === 'pending' ? 'bg-white text-slate-900 font-semibold shadow' : 'text-slate-600 hover:text-slate-900'"
                    >Pending</button>
                    <button
                        @click="statusFilter = 'completed'"
                        class="px-3 py-1.5 text-sm rounded-md transition"
                        :class="statusFilter === 'completed' ? 'bg-white text-slate-900 font-semibold shadow' : 'text-slate-600 hover:text-slate-900'"
                    >Completed</button>
                    <button
                        @click="statusFilter = 'all'"
                        class="px-3 py-1.5 text-sm rounded-md transition"
                        :class="statusFilter === 'all' ? 'bg-white text-slate-900 font-semibold shadow' : 'text-slate-600 hover:text-slate-900'"
                    >All</button>
                </div>

            </div>
        </div>

        {{-- TASK GROUPS --}}
        @if($tasks->isEmpty())
            {{-- Empty State --}}
            <div class="bg-white border border-slate-100 rounded-xl p-12 text-center shadow-sm">
                <i class="fas fa-clipboard-list text-4xl text-slate-300 mb-4"></i>
                <h3 class="text-lg font-medium text-slate-900 mb-2">No tasks found</h3>
                <p class="text-slate-500 mb-4">Create your first care task to get started</p>
                <button
                    @click="showAddTask = true"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-lg shadow transition"
                >
                    <i class="fas fa-plus text-sm"></i>
                    Add Task
                </button>
            </div>

        @else
            <div class="space-y-8">

                {{-- OVERDUE --}}
                @if($overdue->isNotEmpty())
                    <div x-show="statusFilter === 'pending' || statusFilter === 'all'">
                        <h2 class="text-lg font-semibold text-red-600 mb-4 flex items-center gap-2">
                            <i class="fas fa-circle-exclamation"></i>
                            Overdue ({{ $overdue->count() }})
                        </h2>
                        <div class="space-y-3">
                            @foreach($overdue as $task)
                                @include('task.partials.task-card', [
                                    'task'           => $task,
                                    'priorityColors' => $priorityColors,
                                    'statusColors'   => $statusColors,
                                    'isOverdue'      => true,
                                ])
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- TODAY --}}
                @if($todayTasks->isNotEmpty())
                    <div x-show="statusFilter === 'pending' || statusFilter === 'all'">
                        <h2 class="text-lg font-semibold text-slate-900 mb-4 flex items-center gap-2">
                            <i class="fas fa-calendar text-blue-500"></i>
                            Today ({{ $todayTasks->count() }})
                        </h2>
                        <div class="space-y-3">
                            @foreach($todayTasks as $task)
                                @include('task.partials.task-card', [
                                    'task'           => $task,
                                    'priorityColors' => $priorityColors,
                                    'statusColors'   => $statusColors,
                                    'isOverdue'      => false,
                                ])
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- TOMORROW --}}
                @if($tomorrowTasks->isNotEmpty())
                    <div x-show="statusFilter === 'pending' || statusFilter === 'all'">
                        <h2 class="text-lg font-semibold text-slate-900 mb-4 flex items-center gap-2">
                            <i class="fas fa-clock text-slate-400"></i>
                            Tomorrow ({{ $tomorrowTasks->count() }})
                        </h2>
                        <div class="space-y-3">
                            @foreach($tomorrowTasks as $task)
                                @include('task.partials.task-card', [
                                    'task'           => $task,
                                    'priorityColors' => $priorityColors,
                                    'statusColors'   => $statusColors,
                                    'isOverdue'      => false,
                                ])
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- UPCOMING --}}
                @if($upcoming->isNotEmpty())
                    <div x-show="statusFilter === 'pending' || statusFilter === 'all'">
                        <h2 class="text-lg font-semibold text-slate-900 mb-4 flex items-center gap-2">
                            <i class="fas fa-calendar text-slate-400"></i>
                            Upcoming ({{ $upcoming->count() }})
                        </h2>
                        <div class="space-y-3">
                            @foreach($upcoming as $task)
                                @include('task.partials.task-card', [
                                    'task'           => $task,
                                    'priorityColors' => $priorityColors,
                                    'statusColors'   => $statusColors,
                                    'isOverdue'      => false,
                                ])
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- COMPLETED --}}
                @php
                    $completed = $tasks->filter(fn($t) => ($t->task_info['status'] ?? '') === 'completed');
                @endphp
                @if($completed->isNotEmpty())
                    <div x-show="statusFilter === 'completed' || statusFilter === 'all'">
                        <h2 class="text-lg font-semibold text-slate-900 mb-4 flex items-center gap-2">
                            <i class="fas fa-circle-check text-green-500"></i>
                            Completed ({{ $completed->count() }})
                        </h2>
                        <div class="space-y-3">
                            @foreach($completed as $task)
                                @include('task.partials.task-card', [
                                    'task'           => $task,
                                    'priorityColors' => $priorityColors,
                                    'statusColors'   => $statusColors,
                                    'isOverdue'      => false,
                                ])
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>
        @endif

    </div>

    {{-- ADD TASK MODAL --}}
    <div
        x-show="showAddTask"
        x-cloak
        x-transition
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm"
    >
        <div
            @click.away="showAddTask = false; resetForm()"
            class="bg-white w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-2xl shadow-xl p-6"
        >
            {{-- Header --}}
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-slate-900">Add New Task</h2>
                <p class="text-sm text-slate-500 mt-1">Create a care task for a resident</p>
            </div>

            {{-- Form --}}
            <form
                method="POST"
                action="{{ route('tasks.store') }}"
                class="space-y-4"
                @submit="submitting = true"
            >
                @csrf

                {{-- Resident --}}
                <div class="space-y-2">
                    <label class="block text-sm font-medium">Resident</label>
                    <select
                        name="resident_id"
                        x-model="form.resident_id"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                        <option value="">Select a resident</option>
                        @foreach($residents as $resident)
                            <option value="{{ $resident->id }}">
                                {{ $resident->basic_info['first_name'] }} {{ $resident->basic_info['last_name'] }}
                                @if(!empty($resident->placement_info['room_number']))
                                    - Room {{ $resident->placement_info['room_number'] }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Title --}}
                <div class="space-y-2">
                    <label class="block text-sm font-medium">Task Title *</label>
                    <input
                        type="text"
                        name="title"
                        x-model="form.title"
                        required
                        placeholder="e.g. Morning medication"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                </div>

                {{-- Description --}}
                <div class="space-y-2">
                    <label class="block text-sm font-medium">Description</label>
                    <textarea
                        name="description"
                        x-model="form.description"
                        rows="3"
                        placeholder="Task details..."
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    ></textarea>
                </div>

                {{-- Due Date + Time --}}
                <div class="grid grid-cols-2 gap-4">

                    <div class="space-y-2">
                        <label class="block text-sm font-medium">Due Date</label>
                        <input
                            type="date"
                            name="due_date"
                            x-model="form.due_date"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                        >
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-medium">Time</label>
                        <input
                            type="time"
                            name="due_time"
                            x-model="form.due_time"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                        >
                    </div>

                </div>

                {{-- Priority --}}
                <div class="space-y-2">
                    <label class="block text-sm font-medium">Priority</label>
                    <select
                        name="priority"
                        x-model="form.priority"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                        <option value="critical">Critical</option>
                    </select>
                </div>

                {{-- Footer --}}
                <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                    <button
                        type="button"
                        @click="showAddTask = false; resetForm()"
                        class="px-4 py-2 border border-slate-200 rounded-lg hover:bg-slate-50 transition text-sm font-medium"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        :disabled="submitting"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-lg transition text-sm font-medium disabled:opacity-60"
                    >
                        <svg x-show="submitting" class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                        </svg>
                        Create Task
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('taskManager', () => ({
            showAddTask:  false,
            submitting:   false,
            search:       '',
            statusFilter: 'pending',

            form: {
                resident_id: '',
                title:       '',
                description: '',
                due_date:    new Date().toISOString().slice(0, 10),
                due_time:    '',
                priority:    'medium',
            },

            resetForm() {
                this.submitting = false
                this.form = {
                    resident_id: '',
                    title:       '',
                    description: '',
                    due_date:    new Date().toISOString().slice(0, 10),
                    due_time:    '',
                    priority:    'medium',
                }
            }
        }))
    })
</script>

@endsection