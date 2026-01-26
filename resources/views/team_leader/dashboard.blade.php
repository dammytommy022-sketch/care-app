@extends('layouts.app')

@section('title', 'Team Leader Dashboard')

@section('content')
<div class="min-h-screen bg-slate-50">
  <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    {{-- HEADER --}}
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h1 class="text-2xl font-bold text-slate-900">
          Team Lead Dashboard
        </h1>
        <p class="text-sm text-slate-500">
          Welcome, {{ auth()->user()->name ?? 'Manager' }}
        </p>
      </div>

      <a href="{{ route('manager.residents.create') }}"
         class="inline-flex items-center rounded-lg bg-slate-900 px-4 py-2 text-white hover:bg-slate-800">
        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"
             viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
        Add Resident
      </a>
    </div>

    {{-- STATS --}}
    <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
      @foreach ($stats as $label => $value)
        <div class="rounded-xl border border-slate-100 bg-white p-5">
          <p class="text-sm text-slate-500">{{ $label }}</p>
          <p class="text-3xl font-bold text-slate-900">{{ $value }}</p>
        </div>
      @endforeach
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

      {{-- TODAY TASKS --}}
      <div class="rounded-xl border bg-white">
        <div class="flex items-center justify-between border-b p-4">
          <h2 class="flex items-center gap-2 font-semibold">
            📅 Today’s Tasks
          </h2>
          <a href="{{ route('team_leader.tasks') }}"
             class="text-sm text-slate-500 hover:text-slate-900">
            View all →
          </a>
        </div>

        <div class="p-4 space-y-3">
          @forelse ($todayTasks as $task)
            <div class="flex justify-between rounded-lg bg-slate-100 p-3">
              <div>
                <p class="text-sm font-medium">{{ $task->title }}</p>
                <p class="text-xs text-slate-500">
                  ⏰ {{ $task->due_time ?? '—' }}
                </p>
              </div>
              <span class="rounded border px-2 py-1 text-xs">
                {{ $task->priority ?? 'normal' }}
              </span>
            </div>
          @empty
            <p class="py-6 text-center text-sm text-slate-500">
              No tasks scheduled for today
            </p>
          @endforelse
        </div>
      </div>

      {{-- PLANS REVIEW --}}
      <div class="rounded-xl border bg-white">
        <div class="border-b p-4">
          <h2 class="flex items-center gap-2 font-semibold text-amber-600">
            ⚠ Plans Needing Review
          </h2>
        </div>

        <div class="p-4 space-y-3">
          @forelse ($reviewPlans as $plan)
            <div class="rounded-lg bg-amber-50 p-3">
              <p class="text-sm font-medium">{{ $plan->title }}</p>
              <p class="text-xs text-slate-600">
                {{ $plan->resident->full_name ?? 'Resident' }}
              </p>
            </div>
          @empty
            <p class="py-6 text-center text-sm text-slate-500">
              All care plans are up to date
            </p>
          @endforelse
        </div>
      </div>

      {{-- RECENT LOGS --}}
      <div class="rounded-xl border bg-white">
        <div class="border-b p-4">
          <h2 class="font-semibold">📝 Recent Care Logs</h2>
        </div>

        <div class="p-4 space-y-3">
          @forelse ($logs as $log)
            <div class="rounded-lg bg-slate-100 p-3">
              <div class="flex justify-between">
                <p class="text-sm font-medium">
                  {{ $log->resident->full_name ?? 'Resident' }}
                </p>
                <span class="text-xs text-slate-500">
                  {{ $log->created_at->format('M j, g:i a') }}
                </span>
              </div>
              <p class="mt-1 text-sm text-slate-600">
                {{ $log->description }}
              </p>
            </div>
          @empty
            <p class="py-6 text-center text-sm text-slate-500">
              No care logs recorded yet
            </p>
          @endforelse
        </div>
      </div>

      {{-- TASK OVERSIGHT --}}
      <div class="rounded-xl border bg-white">
        <div class="border-b p-4">
          <h2 class="font-semibold">📋 Task Oversight</h2>
        </div>

        <div class="p-4 overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="border-b text-left">
              <tr>
                <th>Task</th>
                <th>Resident</th>
                <th>Worker</th>
                <th>Status</th>
                <th>Due</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($tasks as $task)
                <tr class="border-b">
                  <td>{{ $task->title }}</td>
                  <td>{{ $task->resident->full_name ?? '—' }}</td>
                  <td>{{ $task->assignedUser->name ?? 'Unassigned' }}</td>
                  <td>
                    <span class="rounded px-2 py-1 text-xs
                      {{ $task->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                      {{ ucfirst($task->status) }}
                    </span>
                  </td>
                  <td>{{ $task->due_date }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</div>
@endsection
