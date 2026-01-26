@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50">
    <div class="max-w-6xl mx-auto px-4 py-8 space-y-6">

        {{-- HEADER --}}
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                My Dashboard
            </h1>
            <p class="text-slate-500">
                Your assigned tasks and residents for today
            </p>
        </div>

        {{-- STATS --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            {{-- Tasks Today --}}
            <div class="bg-white rounded-xl shadow p-4 flex items-center gap-4">
                
                <svg class="h-5 w-5 text-slate-500">
                    <use href="#icon-clipboard"/>
                </svg>
                <div>
                    <p class="text-sm text-slate-500">Tasks Today</p>
                    <p class="text-xl font-semibold">{{ $todayTasks->count() }}</p>
                </div>
            </div>

            {{-- Residents --}}
            <div class="bg-white rounded-xl shadow p-4 flex items-center gap-4">
                
                <svg class="h-6 w-6 text-slate-500">
                    <use href="#icon-users"/>
                </svg>
                <div>
                    <p class="text-sm text-slate-500">Residents</p>
                    <p class="text-xl font-semibold">{{ $residents->count() }}</p>
                </div>
            </div>

            {{-- Shift --}}
            <div class="bg-white rounded-xl shadow p-4 flex items-center gap-4">
                
                <svg class="h-6 w-6 text-slate-500">
                    <use href="#icon-clock"/>
                </svg>
                <div>
                    <p class="text-sm text-slate-500">Shift</p>
                    <p class="text-xl font-semibold">08:00 – 16:00</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

            {{-- TODAY TASKS --}}
            <div class="bg-white rounded-xl shadow">
                <div class="border-b px-6 py-4">
                    <h2 class="font-semibold flex items-center gap-2">
                        
                        <svg class="h-5 w-5 text-green-600">
                            <use href="#icon-clipboard"/>
                        </svg>
                        Today’s Tasks
                    </h2>
                </div>

                <div class="p-6 space-y-3">
                    @forelse ($todayTasks as $task)
                        <div class="flex justify-between items-center bg-slate-50 p-3 rounded-lg">
                            <div>
                                <p class="font-medium text-slate-900">
                                    {{ $task->title }}
                                </p>
                                <p class="text-sm text-slate-500">
                                    {{ $task->resident->fullname ?? 'Resident' }}
                                    · {{ $task->schedule->due_time ?? '—' }}
                                </p>
                            </div>

                            <div class="flex items-center gap-3">
                                <span class="px-2 py-1 text-xs rounded-full
                                    {{ $task->priority === 'high'
                                        ? 'bg-red-100 text-red-700'
                                        : 'bg-slate-200 text-slate-700' }}">
                                    {{ $task->priority ?? 'normal' }}
                                </span>

                                <form method="POST" action="{{ route('tasks.complete', $task) }}">
                                    @csrf
                                    <button
                                        class="p-2 border rounded-lg hover:bg-green-50 disabled:opacity-50"
                                        {{ $task->status === 'completed' ? 'disabled' : '' }}
                                    >
                                        
                                        <svg class="h-5 w-5 text-green-600">
                                            {{ $task->status === 'completed' ? 'text-green-600' : '' }}
                                            <use href="#icon-clipboard"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">
                            No tasks assigned for today.
                        </p>
                    @endforelse
                </div>
            </div>

            {{-- ASSIGNED RESIDENTS --}}
            <div class="bg-white rounded-xl shadow">
                <div class="border-b px-6 py-4">
                    <h2 class="font-semibold flex items-center gap-2">
                        
                        <svg class="h-5 w-5 text-green-600">
                            <use href="#icon-users"/>
                        </svg>
                        Assigned Residents
                    </h2>
                </div>

                <div class="p-6 space-y-2">
                    @forelse ($residents as $resident)
                        <div class="p-3 bg-slate-50 rounded-lg">
                            <p class="font-medium text-slate-900">
                                {{ $resident->fullname }}
                            </p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">
                            No residents assigned.
                        </p>
                    @endforelse
                </div>
            </div>

            
        </div>
        
        {{-- TODAY FOCUS --}}
        <div class="bg-white rounded-xl shadow">
            <div class="border-b px-6 py-4">
                <h2 class="font-semibold">Today Focus</h2>
            </div>

            <div class="p-6 space-y-4">
                @forelse ($timeline as $item)
                    <div class="flex gap-3">
                        @if ($item->type === 'task_completed')
                            <svg class="h-5 w-5 text-green-600 mt-1">
                                <use href="#icon-users"/>
                            </svg>
                        @else
                            <svg class="h-5 w-5 text-blue-600 mt-1">    
                                <use href="#icon-clipboard"/>
                            </svg>
                        @endif

                        <div>
                            <p class="text-sm font-medium">
                                {{ $item->description }}
                            </p>
                            <p class="text-xs text-slate-500">
                                {{ $item->resident_name }}
                                · {{ $item->created_at->format('h:i A') }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">
                        No activity yet today.
                    </p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
