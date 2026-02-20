{{-- resources/views/residents/partials/carelog-timeline.blade.php --}}

@php
    $checkTypeColors = [
        'routine'    => 'bg-slate-100 text-slate-600',
        'welfare'    => 'bg-blue-100 text-blue-600',
        'safety'     => 'bg-amber-100 text-amber-600',
        'medical'    => 'bg-purple-100 text-purple-600',
        'behavioral' => 'bg-orange-100 text-orange-600',
        'comfort'    => 'bg-green-100 text-green-600',
    ];

    $checkTypeIcons = [
        'routine'    => 'fa-clock',
        'welfare'    => 'fa-heart',
        'safety'     => 'fa-triangle-exclamation',
        'medical'    => 'fa-pills',
        'behavioral' => 'fa-activity',
        'comfort'    => 'fa-face-smile',
    ];

    $conditionColors = [
        'sleeping'            => 'bg-indigo-50 text-indigo-700',
        'awake_calm'          => 'bg-green-50 text-green-700',
        'awake_alert'         => 'bg-blue-50 text-blue-700',
        'distressed'          => 'bg-red-50 text-red-700',
        'requires_attention'  => 'bg-amber-50 text-amber-700',
    ];

    $moodEmojis = [
        'happy'    => '😊',
        'content'  => '🙂',
        'neutral'  => '😐',
        'anxious'  => '😟',
        'sad'      => '😢',
        'agitated' => '😠',
    ];
@endphp

@if($careLogs->isEmpty())
    {{-- Empty State --}}
    <div class="text-center py-12 text-slate-500">
        <i class="fas fa-eye text-5xl mb-3 opacity-30"></i>
        <p>No care logs recorded yet</p>
    </div>

@else
    <div class="relative">

        {{-- Vertical timeline line --}}
        <div class="absolute left-5 top-0 bottom-0 w-px bg-slate-200"></div>

        <div class="space-y-6">
            @foreach($careLogs as $log)

                @php
                    $logInfo    = $log->log_info ?? [];
                    $metaInfo   = $log->meta_info ?? [];
                    $type       = $logInfo['check_type'] ?? 'routine';
                    $colorClass = $checkTypeColors[$type] ?? 'bg-slate-100 text-slate-600';
                    $iconClass  = $checkTypeIcons[$type] ?? 'fa-clock';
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

                                {{-- Check Type --}}
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $colorClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $type)) }}
                                </span>

                                {{-- Condition --}}
                                @if(!empty($logInfo['condition']))
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $conditionColors[$logInfo['condition']] ?? 'bg-slate-50 text-slate-700' }}">
                                        {{ ucfirst(str_replace('_', ' ', $logInfo['condition'])) }}
                                    </span>
                                @endif

                                {{-- Mood --}}
                                @if(!empty($logInfo['mood']))
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs border border-slate-200">
                                        {{ $moodEmojis[$logInfo['mood']] ?? '' }} {{ ucfirst($logInfo['mood']) }}
                                    </span>
                                @endif

                                {{-- Follow-up Flag --}}
                                @if(!empty($logInfo['requires_followup']))
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-red-50 text-red-600">
                                        <i class="fas fa-flag text-xs"></i>
                                        Follow-up Required
                                    </span>
                                @endif

                            </div>

                            {{-- Time + Delete --}}
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="flex items-center gap-1 text-xs text-slate-500 whitespace-nowrap">
                                    <i class="fas fa-clock text-xs"></i>
                                    {{ \Carbon\Carbon::parse($logInfo['check_time'] ?? $log->created_at)->format('M d, g:i A') }}
                                </span>

                                <form method="POST"
                                      action="{{ route('residents.carelogs.destroy', [$resident->id, $log->id]) }}"
                                      onsubmit="return confirm('Delete this care log?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-slate-300 hover:text-red-500 transition">
                                        <i class="fas fa-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>

                        </div>

                        {{-- Location --}}
                        @if(!empty($metaInfo['location']))
                            <div class="flex items-center gap-1 text-sm text-slate-600 mb-2">
                                <i class="fas fa-map-pin text-xs"></i>
                                {{ $metaInfo['location'] }}
                            </div>
                        @endif

                        {{-- Observations --}}
                        @if(!empty($logInfo['observations']))
                            <p class="text-sm text-slate-600 leading-relaxed mb-2">
                                {{ $logInfo['observations'] }}
                            </p>
                        @endif

                        {{-- Action Taken --}}
                        @if(!empty($logInfo['action_taken']))
                            <div class="mt-2 p-2 bg-slate-50 rounded-lg">
                                <div class="flex items-start gap-1 text-xs text-slate-700">
                                    <i class="fas fa-file-lines text-xs mt-0.5"></i>
                                    <span><strong>Action:</strong> {{ $logInfo['action_taken'] }}</span>
                                </div>
                            </div>
                        @endif

                        {{-- Staff --}}
                        @if(!empty($metaInfo['staff_name']))
                            <div class="flex items-center gap-1 mt-3 text-xs text-slate-500">
                                <i class="fas fa-user text-xs"></i>
                                {{ $metaInfo['staff_name'] }}
                            </div>
                        @endif

                    </div>
                </div>

            @endforeach
        </div>
    </div>
@endif