{{-- resources/views/residents/partials/activity-timeline.blade.php --}}

@php
    $activityColors = [
        'meal'       => 'bg-orange-100 text-orange-600',
        'bathing'    => 'bg-blue-100 text-blue-600',
        'toileting'  => 'bg-green-100 text-green-600',
        'medication' => 'bg-purple-100 text-purple-600',
        'behavior'   => 'bg-amber-100 text-amber-600',
        'exercise'   => 'bg-emerald-100 text-emerald-600',
        'social'     => 'bg-pink-100 text-pink-600',
        'sleep'      => 'bg-indigo-100 text-indigo-600',
        'hygiene'    => 'bg-cyan-100 text-cyan-600',
        'other'      => 'bg-slate-100 text-slate-600',
    ];

    $activityIcons = [
        'meal'       => 'fa-utensils',
        'bathing'    => 'fa-droplet',
        'toileting'  => 'fa-circle-dot',
        'medication' => 'fa-pills',
        'behavior'   => 'fa-brain',
        'exercise'   => 'fa-person-running',
        'social'     => 'fa-users',
        'sleep'      => 'fa-moon',
        'hygiene'    => 'fa-sparkles',
        'other'      => 'fa-clock',
    ];

    $moodEmojis = [
        'happy'    => '😊',
        'content'  => '🙂',
        'neutral'  => '😐',
        'sad'      => '😢',
        'anxious'  => '😟',
        'agitated' => '😠',
        'confused' => '😕',
    ];
@endphp

@if($activities->isEmpty())
    <div class="text-center py-12 text-slate-500">
        <i class="fas fa-clock text-5xl mb-3 opacity-30"></i>
        <p>No activities recorded yet</p>
    </div>
@else
    <div class="relative">

        {{-- Vertical timeline line --}}
        <div class="absolute left-5 top-0 bottom-0 w-px bg-slate-200"></div>

        <div class="space-y-6">
            @foreach($activities as $activity)
                @php
                    $type       = $activity->activity_type ?? 'other';
                    $colorClass = $activityColors[$type] ?? 'bg-slate-100 text-slate-600';
                    $iconClass  = $activityIcons[$type] ?? 'fa-clock';
                @endphp

                <div class="relative flex gap-4 pl-2">

                    {{-- Icon Bubble --}}
                    <div class="relative z-10 flex items-center justify-center w-7 h-7 rounded-full shrink-0 {{ $colorClass }}">
                        <i class="fas {{ $iconClass }} text-xs"></i>
                    </div>

                    {{-- Card --}}
                    <div class="flex-1 bg-white border border-slate-100 rounded-xl p-4 hover:shadow-md transition-shadow">

                        {{-- Top Row: Badges + Time + Delete --}}
                        <div class="flex items-start justify-between gap-2 mb-2">

                            {{-- Badges --}}
                            <div class="flex items-center gap-2 flex-wrap">

                                {{-- Activity Type --}}
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $colorClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $type)) }}
                                </span>

                                @if(!empty($activity->meal_type))
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs border border-slate-200 capitalize">
                                        {{ $activity->meal_type }}
                                    </span>
                                @endif

                                @if(!empty($activity->meal_intake))
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs border border-slate-200 capitalize">
                                        Intake: {{ $activity->meal_intake }}
                                    </span>
                                @endif

                                @if(!empty($activity->medication_name))
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs border border-slate-200">
                                        {{ $activity->medication_name }}
                                        @if(!empty($activity->medication_dosage)) {{ $activity->medication_dosage }} @endif
                                    </span>
                                @endif

                                @if(!empty($activity->behavior_type))
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs border border-slate-200 capitalize">
                                        {{ $activity->behavior_type }}
                                    </span>
                                @endif

                                @if(!empty($activity->mood))
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs border border-slate-200">
                                        {{ $moodEmojis[$activity->mood] ?? '' }} {{ ucfirst($activity->mood) }}
                                    </span>
                                @endif

                            </div>

                            {{-- Time + Delete --}}
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="flex items-center gap-1 text-xs text-slate-500 whitespace-nowrap">
                                    <i class="fas fa-clock text-xs"></i>
                                    {{ \Carbon\Carbon::parse($activity->activity_time ?? $activity->created_at)->format('M d, g:i A') }}
                                </span>

                                <form method="POST"
                                      action="{{ route('residents.activities.destroy', [$resident->id, $activity->id]) }}"
                                      onsubmit="return confirm('Delete this activity?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-slate-300 hover:text-red-500 transition">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>

                        </div>

                        {{-- Activity Specific Details --}}
                        <div class="space-y-1.5 mb-3">

                            @if(!empty($activity->bathing_type))
                                <p class="text-sm text-slate-600">
                                    <span class="font-medium">Type:</span>
                                    {{ ucfirst(str_replace('_', ' ', $activity->bathing_type)) }}
                                </p>
                            @endif

                            @if(!empty($activity->toileting_type))
                                <p class="text-sm text-slate-600">
                                    <span class="font-medium">Assistance:</span>
                                    {{ ucfirst($activity->toileting_type) }}
                                </p>
                            @endif

                            @if(!empty($activity->medication_route) && !empty($activity->medication_name))
                                <p class="text-sm text-slate-600">
                                    <span class="font-medium">Route:</span>
                                    {{ ucfirst($activity->medication_route) }}
                                </p>
                            @endif

                            @if(!empty($activity->assistance_level))
                                <p class="text-sm text-slate-600">
                                    <span class="font-medium">Assistance:</span>
                                    {{ ucfirst(str_replace('_', ' ', $activity->assistance_level)) }}
                                </p>
                            @endif

                            @if(!empty($activity->duration_minutes))
                                <p class="text-sm text-slate-600">
                                    <span class="font-medium">Duration:</span>
                                    {{ $activity->duration_minutes }} minutes
                                </p>
                            @endif

                        </div>

                        {{-- Notes --}}
                        @if(!empty($activity->notes))
                            <p class="text-sm text-slate-600 leading-relaxed mb-3">
                                {{ $activity->notes }}
                            </p>
                        @endif

                        {{-- Staff --}}
                        @if(!empty($activity->staff_name))
                            <div class="flex items-center gap-1 text-xs text-slate-500">
                                <i class="fas fa-user text-xs"></i>
                                {{ $activity->staff_name }}
                            </div>
                        @endif

                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif