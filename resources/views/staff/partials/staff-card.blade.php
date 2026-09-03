{{-- resources/views/staff/partials/staff-card.blade.php --}}

@php
    $profile  = $user->profile ?? [];
    $position = $profile["position"] ?? "support_worker";
    $isActive = $user->is_active !== false;
    $parts    = explode(" ", $user->name ?? "");
    $initials = strtoupper(implode("", array_map(fn($p) => substr($p,0,1), $parts)));
    $initials = substr($initials, 0, 2) ?: strtoupper(substr($user->email, 0, 1));
@endphp

<div
    role="button"
    tabindex="0"
    @click="openEdit({{ $user->id }})"
    @keydown.enter="openEdit({{ $user->id }})"
    @keydown.space.prevent="openEdit({{ $user->id }})"
    aria-label="Edit {{ $user->name ?? $user->email }}"
    class="group bg-white border border-slate-100 rounded-xl p-5 shadow-sm cursor-pointer transition hover:border-slate-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-slate-400 @if(!$isActive) opacity-60 @endif"
>
    <div class="flex items-start gap-4">

        <div class="h-12 w-12 rounded-full ring-2 ring-slate-100 bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center text-slate-600 font-medium text-sm shrink-0">
            {{ $initials }}
        </div>

        <div class="flex-1 min-w-0">

            <div class="flex items-start justify-between gap-2">
                <div>
                    <h3 class="font-semibold text-slate-900">{{ $user->name ?? "Unnamed" }}</h3>
                    <p class="text-sm text-slate-500 truncate">{{ $user->email }}</p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    @if(!$isActive)
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-slate-50 text-slate-600 border border-slate-200">Inactive</span>
                    @endif
                    <i class="fas fa-pen text-xs text-slate-300 group-hover:text-slate-500 transition" aria-hidden="true"></i>
                </div>
            </div>

            <div class="flex flex-wrap gap-2 mt-3">

                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium border {{ $positionColors[$position] ?? "bg-slate-100 text-slate-700 border-slate-200" }}">
                    {{ $positionLabels[$position] ?? ucfirst($position) }}
                </span>

                @if(($user->role ?? "") === "admin")
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-purple-50 text-purple-600 border border-purple-200">
                        <i class="fas fa-shield-halved text-xs"></i> System Admin
                    </span>
                @endif

                @if(!empty($profile["department"]))
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs border border-slate-200 {{ $departmentColors[$profile["department"]] ?? "bg-slate-50 text-slate-700" }}">
                        <i class="fas fa-building text-xs"></i> {{ ucfirst($profile["department"]) }}
                    </span>
                @endif

                @if(!empty($profile["shift"]))
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs bg-slate-50 text-slate-600 border border-slate-200">
                        <i class="fas fa-clock text-xs"></i> {{ ucfirst($profile["shift"]) }} shift
                    </span>
                @endif

            </div>

            <div class="flex flex-wrap items-center gap-3 mt-3 text-xs text-slate-500">

                @if(!empty($profile["phone"]))
                    <span class="flex items-center gap-1">
                        <i class="fas fa-phone text-xs"></i> {{ $profile["phone"] }}
                    </span>
                @endif

                @if(!empty($profile["start_date"]))
                    <span class="flex items-center gap-1">
                        <i class="fas fa-calendar text-xs"></i>
                        Since {{ \Carbon\Carbon::parse($profile["start_date"])->format("M Y") }}
                    </span>
                @endif

                @if(!empty($profile["shift_start_time"]) && !empty($profile["shift_end_time"]))
                    <span class="flex items-center gap-1 text-blue-600">
                        <i class="fas fa-clock text-xs"></i>
                        {{ $profile["shift_start_time"] }} - {{ $profile["shift_end_time"] }}
                    </span>
                @endif

            </div>
        </div>
    </div>
</div>