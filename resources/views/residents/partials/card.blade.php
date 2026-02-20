{{-- resources/views/residents/partials/card.blade.php --}}
@props(['plan'])

@php
    $categoryColors = [
        'personal_care' => 'bg-blue-100 text-blue-700',
        'nutrition' => 'bg-green-100 text-green-700',
        'mobility' => 'bg-purple-100 text-purple-700',
        'medication' => 'bg-red-100 text-red-700',
        'social' => 'bg-yellow-100 text-yellow-700',
        'mental_health' => 'bg-indigo-100 text-indigo-700',
        'sleep' => 'bg-gray-100 text-gray-700',
        'communication' => 'bg-pink-100 text-pink-700',
        'other' => 'bg-slate-100 text-slate-700',
    ];

    $statusColors = [
        'active' => 'bg-green-100 text-green-700',
        'under_review' => 'bg-yellow-100 text-yellow-700',
        'completed' => 'bg-blue-100 text-blue-700',
        'discontinued' => 'bg-red-100 text-red-700',
    ];

    $priorityColors = [
        'low' => 'bg-gray-100 text-gray-700',
        'medium' => 'bg-yellow-100 text-yellow-700',
        'high' => 'bg-red-100 text-red-700',
        'critical' => 'bg-red-600 text-white',
    ];

    $isReviewOverdue = !empty($plan->review_info['review_date']) 
        && \Carbon\Carbon::parse($plan->review_info['review_date'])->isPast();
@endphp

<div 
    class="group p-5 hover:shadow-lg transition-all duration-300 cursor-pointer border border-slate-100 hover:border-slate-200 bg-white rounded-xl"
    @click="openEdit({{ $plan->id }})"
>

    <div class="flex items-start justify-between gap-4">

        {{-- LEFT SIDE --}}
        <div class="flex items-start gap-4 flex-1">

            <div class="p-2.5 rounded-xl {{ $categoryColors[$plan->plan_info['category'] ?? 'other'] }}">
                <span class="h-5 w-5 inline-block">📋</span>
            </div>

            <div class="flex-1 min-w-0">

                {{-- TITLE + BADGES --}}
                <div class="flex items-center gap-2 flex-wrap">
                    <h3 class="font-semibold text-slate-900 group-hover:text-slate-700 transition-colors truncate">
                        {{ $plan->plan_info['title'] ?? 'Untitled Plan' }}
                    </h3>

                    <span class="px-2 py-0.5 rounded text-xs font-medium {{ $statusColors[$plan->plan_info['status'] ?? 'active'] }}">
                        {{ str_replace('_',' ', ucfirst($plan->plan_info['status'] ?? 'active')) }}
                    </span>

                    <span class="px-2 py-0.5 rounded text-xs font-medium {{ $priorityColors[$plan->plan_info['priority'] ?? 'medium'] }}">
                        {{ ucfirst($plan->plan_info['priority'] ?? 'medium') }}
                    </span>
                </div>

                {{-- GOAL --}}
                @if(!empty($plan->plan_info['goal']))
                    <p class="text-sm text-slate-600 mt-1.5 line-clamp-2">
                        {{ $plan->plan_info['goal'] }}
                    </p>
                @endif

                {{-- FREQUENCY + REVIEW --}}
                <div class="flex items-center gap-4 mt-3 text-xs text-slate-500">

                    @if(!empty($plan->plan_info['frequency']))
                        <span class="capitalize">
                            {{ str_replace('_',' ',$plan->plan_info['frequency']) }}
                        </span>
                    @endif

                    @if(!empty($plan->review_info['review_date']))
                        <span class="flex items-center gap-1 {{ $isReviewOverdue ? 'text-red-600' : '' }}">
                            @if($isReviewOverdue)
                                <span>⚠️</span>
                            @endif
                            <span>
                                📅 Review: {{ \Carbon\Carbon::parse($plan->review_info['review_date'])->format('M d, Y') }}
                            </span>
                        </span>
                    @endif

                </div>
            </div>
        </div>

        {{-- RIGHT SIDE - Dropdown Menu --}}
        <div class="relative flex items-center gap-2" x-data="{ open: false }" @click.stop>

            <button 
                @click="open = !open"
                class="h-8 w-8 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center border rounded"
            >
                ⋮
            </button>

            <div 
                x-show="open"
                x-transition
                @click.away="open = false"
                class="absolute right-0 top-full mt-1 bg-white border rounded shadow-md z-10 text-sm w-40"
            >
                {{-- EDIT --}}
                <button 
                    @click="openEdit({{ $plan->id }}); open = false"
                    class="w-full text-left px-4 py-2 hover:bg-slate-50"
                >
                    Edit Plan
                </button>

                {{-- DELETE --}}
                <form method="POST" 
                      action="{{ route('residents.careplans.destroy', [$plan->resident_id, $plan->id]) }}"
                      onsubmit="return confirm('Are you sure?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full text-left px-4 py-2 hover:bg-red-50 text-red-600">
                        Delete Plan
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>