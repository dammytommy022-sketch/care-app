{{-- resources/views/tasks/partials/task-card.blade.php --}}

@php
    // Change the @php block at the top of task-card
    $taskInfo     = $task->task_info ?? [];
    $scheduleInfo = $task->schedule_info ?? [];
    $metaInfo     = $task->meta_info ?? [];
    $status       = $task->status ?? 'pending';         // flat column now
    $priority     = $metaInfo['priority'] ?? 'medium';  // lives in meta_info
    $isDone       = $status === 'completed';
@endphp

<div class="bg-white border border-slate-100 rounded-xl p-4 shadow-sm hover:shadow-md transition-shadow @if($isOverdue) border-l-4 border-l-red-400 @endif @if($isDone) opacity-70 @endif">
    <div class="flex items-start gap-4">

        {{-- Complete Button --}}
        @if(!$isDone)
            <form method="POST" action="{{ route("tasks.complete", $task->id) }}" class="shrink-0 mt-0.5">
                @csrf
                @method("PATCH")
                <button type="submit"
                    class="w-6 h-6 rounded-full border-2 border-slate-300 hover:border-green-500 hover:bg-green-50 transition flex items-center justify-center">
                    <i class="fas fa-check text-xs text-transparent hover:text-green-500"></i>
                </button>
            </form>
        @else
            <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center shrink-0 mt-0.5">
                <i class="fas fa-check text-xs text-green-600"></i>
            </div>
        @endif

        {{-- Content --}}
        <div class="flex-1 min-w-0">

            {{-- Title Row --}}
            <div class="flex items-start justify-between gap-2">
                <h4 class="font-medium text-slate-900 @if($isDone) line-through text-slate-400 @endif">
                    {{ $taskInfo['title'] ?? 'Untitled Task' }}
                </h4>

                <div class="flex items-center gap-2 shrink-0">

                    {{-- Priority Badge --}}
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $priorityColors[$priority] ?? "bg-slate-100 text-slate-600" }}">
                        {{ ucfirst($priority) }}
                    </span>

                    {{-- Status Badge --}}
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$status] ?? "bg-slate-100 text-slate-600" }}">
                        {{ ucfirst($status) }}
                    </span>

                    {{-- Delete --}}
                    <form method="POST" action="{{ route("tasks.destroy", $task->id) }}"
                          onsubmit="return confirm(\"Delete this task?\")">
                        @csrf
                        @method("DELETE")
                        <button type="submit" class="text-slate-300 hover:text-red-500 transition">
                            <i class="fas fa-trash text-xs"></i>
                        </button>
                    </form>

                </div>
            </div>

            {{-- Description --}}
            @if(!empty($taskInfo['description']))
                <p class="text-sm text-slate-500 mt-1">{{ $taskInfo['description'] }}</p>
            @endif

            {{-- Meta Row --}}
            <div class="flex flex-wrap items-center gap-3 mt-2 text-xs text-slate-400">

                {{-- Resident --}}
                @if($task->resident)
                    <span class="flex items-center gap-1">
                        <i class="fas fa-user text-xs"></i>
                        {{ $task->resident->basic_info["first_name"] ?? "" }}
                        {{ $task->resident->basic_info["last_name"] ?? "" }}
                    </span>
                @endif

                {{-- Due Date --}}
                @if(!empty($scheduleInfo['due_date']))
                    <span class="flex items-center gap-1 @if($isOverdue) text-red-500 font-medium @endif">
                        <i class="fas fa-calendar text-xs"></i>
                        {{ \Carbon\Carbon::parse($scheduleInfo['due_date'])->format("M d, Y") }}
                        @if(!empty($scheduleInfo["due_time"]))
                            at {{ $scheduleInfo["due_time"] }}
                        @endif
                    </span>
                @endif

                {{-- Completed By --}}
                @if($isDone && !empty($metaInfo['completed_by']))
                    <span class="flex items-center gap-1 text-green-600">
                        <i class="fas fa-circle-check text-xs"></i>
                        Completed by {{ $metaInfo["completed_by"] }}
                    </span>  
                @endif

            </div>

        </div>
    </div>
</div>