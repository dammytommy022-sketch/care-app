@extends('layouts.app')

@push('styles')
<style>
    [x-cloak] { display: none !important; }
</style>
@endpush

@section('content')

@php
    $buildingColors = [
        'bg-blue-500', 'bg-emerald-500', 'bg-amber-500',
        'bg-purple-500', 'bg-rose-500', 'bg-cyan-500'
    ];
    $shiftColors = [
        'day'       => 'bg-amber-50 text-amber-700',
        'night'     => 'bg-indigo-50 text-indigo-700',
        // legacy values kept for older assignments
        'morning'   => 'bg-amber-50 text-amber-700',
        'afternoon' => 'bg-blue-50 text-blue-700',
        'flexible'  => 'bg-green-50 text-green-700',
    ];
    $buildingRoles = [
        'Building Manager',
        'Team Leader',
        'Senior Carer',
        'Support Worker',
        'Night Supervisor',
        'Nurse',
        'Activities Coordinator',
        'Housekeeping',
        'Maintenance',
    ];
    $totalStaffAssigned     = $assignments->where('is_active', true)->pluck('user_id')->unique()->count();
    $totalResidentsAssigned = $residents->whereNotNull('building_id')->count();

    // Slim building data for Alpine JS (don't expose full models)
    $buildingsForJs = $buildings->map(fn($b) => [
        'id'          => $b->id,
        'name'        => $b->name,
        'code'        => $b->code,
        'description' => $b->description,
        'capacity'    => $b->capacity,
        'address'     => $b->address,
        'notes'       => $b->notes,
    ])->values();
@endphp

<div x-data="buildingManager()" x-init="init()" class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- FLASH MESSAGES --}}
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-transition
                class="mb-6 p-4 rounded-lg bg-green-50 border border-green-200 text-green-800 flex justify-between items-center">
                <span>{{ session('success') }}</span>
                <button @click="show = false" aria-label="Dismiss message" class="text-green-600 hover:text-green-900">
                    <i class="fas fa-xmark" aria-hidden="true"></i>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div x-data="{ show: true }" x-show="show" x-transition
                class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200 text-red-800">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="font-semibold mb-1">Please fix the following errors:</p>
                        <ul class="list-disc list-inside text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button @click="show = false" aria-label="Dismiss errors" class="text-red-600 hover:text-red-900">
                        <i class="fas fa-xmark" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        @endif

        {{-- HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Buildings & Assignments</h1>
                <p class="text-slate-500 mt-1">Manage locations and assign staff to buildings</p>
            </div>
            <button type="button" @click="openCreate()"
                class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-lg shadow transition hover:scale-105 active:scale-95">
                <i class="fas fa-plus text-sm" aria-hidden="true"></i> Add Building
            </button>
        </div>

        {{-- STATS --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <div class="bg-white border border-slate-100 rounded-xl p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Total Buildings</p>
                        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $buildings->count() }}</p>
                    </div>
                    <div class="p-3 bg-blue-50 rounded-xl"><i class="fas fa-building text-blue-600" aria-hidden="true"></i></div>
                </div>
            </div>
            <div class="bg-white border border-slate-100 rounded-xl p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Staff Assigned</p>
                        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $totalStaffAssigned }}</p>
                    </div>
                    <div class="p-3 bg-emerald-50 rounded-xl"><i class="fas fa-user-check text-emerald-600" aria-hidden="true"></i></div>
                </div>
            </div>
            <div class="bg-white border border-slate-100 rounded-xl p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Residents Assigned</p>
                        <p class="text-2xl font-bold text-slate-900 mt-1">{{ $totalResidentsAssigned }}</p>
                    </div>
                    <div class="p-3 bg-amber-50 rounded-xl"><i class="fas fa-users text-amber-600" aria-hidden="true"></i></div>
                </div>
            </div>
        </div>

        {{-- MAIN GRID --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- BUILDINGS LIST --}}
            <div class="lg:col-span-1 space-y-4">
                <h2 class="text-lg font-semibold text-slate-900">Buildings</h2>

                @if($buildings->isEmpty())
                    <div class="bg-white border border-slate-100 rounded-xl p-8 text-center shadow-sm">
                        <i class="fas fa-building text-4xl text-slate-300 mb-3" aria-hidden="true"></i>
                        <p class="text-slate-500 text-sm">No buildings yet. Add one to get started.</p>
                    </div>
                @else
                    @foreach($buildings as $building)
                        @php
                            $firstChar  = !empty($building->code) ? strtoupper($building->code[0]) : 'A';
                            $colorIndex = ord($firstChar) % count($buildingColors);
                            $color      = $buildingColors[$colorIndex];
                            $bResidents = $residents->where('building_id', $building->id)->count();
                            $bStaff     = $assignments->where('building_id', $building->id)->where('is_active', true)->count();
                        @endphp
                        <div
                            @click="selectBuilding({{ $building->id }})"
                            @keydown.enter="selectBuilding({{ $building->id }})"
                            @keydown.space.prevent="selectBuilding({{ $building->id }})"
                            tabindex="0"
                            role="button"
                            :aria-pressed="selectedBuildingId === {{ $building->id }}"
                            :class="selectedBuildingId === {{ $building->id }}
                                ? 'border-slate-900 ring-1 ring-slate-900 shadow-md'
                                : 'border-slate-100 hover:shadow-md'"
                            class="bg-white border rounded-xl p-4 cursor-pointer transition-all shadow-sm focus:outline-none focus:ring-2 focus:ring-slate-400"
                        >
                            <div class="flex items-start gap-3">
                                <div class="{{ $color }} text-white rounded-xl w-10 h-10 flex items-center justify-center font-bold text-lg shrink-0">
                                    {{ $building->code }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between gap-2">
                                        <div>
                                            <h3 class="font-semibold text-slate-900 text-sm">{{ $building->name }}</h3>
                                            @if($building->description)
                                                <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">{{ $building->description }}</p>
                                            @endif
                                        </div>
                                        <div class="flex gap-1 shrink-0" @click.stop>
                                            <button type="button" @click="openEdit({{ $building->id }})"
                                                aria-label="Edit building"
                                                class="h-7 w-7 flex items-center justify-center rounded hover:bg-slate-100 transition">
                                                <i class="fas fa-pencil text-xs text-slate-500" aria-hidden="true"></i>
                                            </button>
                                            <button type="button" @click="confirmDelete({{ $building->id }})"
                                                aria-label="Delete building"
                                                class="h-7 w-7 flex items-center justify-center rounded hover:bg-red-50 transition">
                                                <i class="fas fa-trash text-xs text-red-500" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="flex gap-3 mt-2 text-xs text-slate-600">
                                        <span class="flex items-center gap-1">
                                            <i class="fas fa-users text-xs" aria-hidden="true"></i> {{ $bResidents }} residents
                                        </span>
                                        <span class="flex items-center gap-1">
                                            <i class="fas fa-user-check text-xs" aria-hidden="true"></i> {{ $bStaff }} staff
                                        </span>
                                        @if($building->capacity)
                                            <span class="text-slate-400">Cap: {{ $building->capacity }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            {{-- ASSIGNMENT PANEL --}}
            <div class="lg:col-span-2">

                {{-- Nothing selected --}}
                <div x-show="selectedBuildingId === null" x-cloak
                    class="bg-white border border-slate-100 rounded-xl flex items-center justify-center min-h-[300px] shadow-sm">
                    <div class="text-center">
                        <i class="fas fa-building text-4xl text-slate-300 mb-3" aria-hidden="true"></i>
                        <p class="text-slate-500">Select a building to manage staff and resident assignments</p>
                    </div>
                </div>

                {{-- Per-building panel --}}
                @foreach($buildings as $building)
                    @php
                        $bAssignments  = $assignments->where('building_id', $building->id)->where('is_active', true);
                        $bResidents    = $residents->where('building_id', $building->id);
                        $unassigned    = $residents->whereNull('building_id');
                        $otherBuilding = $residents->where('building_id', '!=', $building->id)->whereNotNull('building_id');
                    @endphp

                    <template x-if="selectedBuildingId === {{ $building->id }}">
                        <div x-transition class="space-y-4">

                            {{-- Building header card --}}
                            <div class="bg-white border border-slate-100 rounded-xl p-4 shadow-sm flex items-center gap-2">
                                <i class="fas fa-building text-slate-400" aria-hidden="true"></i>
                                <div>
                                    <h3 class="text-lg font-semibold text-slate-900">{{ $building->name }}</h3>
                                    @if($building->description)
                                        <p class="text-sm text-slate-500">{{ $building->description }}</p>
                                    @endif
                                </div>
                            </div>

                            {{-- Tabs --}}
                            <div x-data="{ panelTab: 'staff' }">

                                <div class="flex bg-white border border-slate-100 p-1 rounded-lg gap-1 w-fit shadow-sm" role="tablist">
                                    <button type="button" @click="panelTab = 'staff'"
                                        role="tab"
                                        :aria-selected="panelTab === 'staff'"
                                        :class="panelTab === 'staff' ? 'bg-slate-900 text-white font-medium' : 'text-slate-600 hover:text-slate-900'"
                                        class="px-3 py-1.5 text-sm rounded-md transition">
                                        Staff ({{ $bAssignments->count() }})
                                    </button>
                                    <button type="button" @click="panelTab = 'residents'"
                                        role="tab"
                                        :aria-selected="panelTab === 'residents'"
                                        :class="panelTab === 'residents' ? 'bg-slate-900 text-white font-medium' : 'text-slate-600 hover:text-slate-900'"
                                        class="px-3 py-1.5 text-sm rounded-md transition">
                                        Residents ({{ $bResidents->count() }})
                                    </button>
                                </div>

                                {{-- STAFF TAB --}}
                                <div x-show="panelTab === 'staff'" x-transition role="tabpanel" class="mt-4 space-y-4">
                                    <div class="flex justify-end">
                                        <button type="button" @click="openStaffAssign({{ $building->id }})"
                                            class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-lg shadow transition">
                                            <i class="fas fa-plus text-xs" aria-hidden="true"></i> Assign Staff
                                        </button>
                                    </div>

                                    @if($bAssignments->isEmpty())
                                        <div class="bg-white border border-slate-100 rounded-xl p-10 text-center shadow-sm">
                                            <i class="fas fa-user-check text-4xl text-slate-300 mb-3" aria-hidden="true"></i>
                                            <p class="text-slate-500">No staff assigned to this building yet.</p>
                                        </div>
                                    @else
                                        <div class="space-y-3">
                                            @foreach($bAssignments as $assignment)
                                                @php
                                                    $staff = $assignment->staff;
                                                    $name  = trim($staff->name ?? '');
                                                    if ($name) {
                                                        $parts = preg_split('/\s+/', $name);
                                                        $initials = strtoupper(
                                                            substr($parts[0], 0, 1) .
                                                            (isset($parts[1]) ? substr($parts[1], 0, 1) : '')
                                                        );
                                                    } else {
                                                        $initials = strtoupper(substr($staff->email ?? 'S', 0, 1));
                                                    }
                                                    $shiftInfo = $assignment->shift_info ?? [];
                                                @endphp
                                                <div class="bg-white border border-slate-100 rounded-xl p-4 shadow-sm">
                                                    <div class="flex items-start justify-between gap-3">
                                                        <div class="flex items-center gap-3">
                                                            <div class="h-10 w-10 rounded-full bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center text-slate-600 text-sm font-medium shrink-0">
                                                                {{ $initials }}
                                                            </div>
                                                            <div>
                                                                <p class="font-medium text-slate-900 text-sm">{{ $staff->name ?? 'Unknown' }}</p>
                                                                <p class="text-xs text-slate-500">{{ $staff->email ?? '' }}</p>
                                                                @if(!empty($assignment->role_in_building))
                                                                    <p class="text-xs text-slate-600 mt-0.5">{{ $assignment->role_in_building }}</p>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <form method="POST" action="{{ route('admin.buildings.assignments.destroy', [$building->id, $assignment->id]) }}"
                                                              onsubmit="return confirm('Remove this staff assignment?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" aria-label="Remove staff assignment"
                                                                class="h-8 w-8 flex items-center justify-center text-red-400 hover:text-red-600 transition">
                                                                <i class="fas fa-trash text-xs" aria-hidden="true"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                    <div class="flex flex-wrap gap-2 mt-3">
                                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs {{ $shiftColors[$shiftInfo['shift'] ?? 'day'] ?? 'bg-slate-100 text-slate-600' }}">
                                                            <i class="fas fa-clock text-xs" aria-hidden="true"></i>
                                                            {{ ucfirst($shiftInfo['shift'] ?? 'day') }} shift
                                                        </span>
                                                        @if(!empty($shiftInfo['start_time']) && !empty($shiftInfo['end_time']))
                                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs border border-slate-200">
                                                                {{ $shiftInfo['start_time'] }} - {{ $shiftInfo['end_time'] }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                {{-- RESIDENTS TAB --}}
                                <div x-show="panelTab === 'residents'" x-transition role="tabpanel" class="mt-4 space-y-4">

                                    {{-- Assigned to this building --}}
                                    @if($bResidents->isNotEmpty())
                                        <div>
                                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Assigned to this building</p>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                                @foreach($bResidents as $resident)
                                                    @php
                                                        $fn = $resident->basic_info['first_name'] ?? '';
                                                        $ln = $resident->basic_info['last_name'] ?? '';
                                                        $ri = strtoupper(substr($fn, 0, 1) . substr($ln, 0, 1)) ?: 'R';
                                                    @endphp
                                                    <div class="flex items-center justify-between p-3 bg-emerald-50 rounded-lg border border-emerald-100">
                                                        <div class="flex items-center gap-3">
                                                            <div class="h-8 w-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-700 text-xs font-medium shrink-0">
                                                                {{ $ri }}
                                                            </div>
                                                            <div>
                                                                <p class="text-sm font-medium text-slate-900">{{ trim($fn . ' ' . $ln) ?: 'Unnamed' }}</p>
                                                                @if(!empty($resident->placement_info['room_number']))
                                                                    <p class="text-xs text-slate-500">Room {{ $resident->placement_info['room_number'] }}</p>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <form method="POST" action="{{ route('admin.buildings.residents.remove', [$building->id, $resident->id]) }}">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" aria-label="Remove resident from building"
                                                                class="h-8 w-8 flex items-center justify-center text-red-400 hover:text-red-600 transition">
                                                                <i class="fas fa-xmark text-xs" aria-hidden="true"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Unassigned --}}
                                    @if($unassigned->isNotEmpty())
                                        <div>
                                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">Unassigned Residents</p>
                                            <div class="space-y-2">
                                                @foreach($unassigned as $resident)
                                                    @php
                                                        $fn = $resident->basic_info['first_name'] ?? '';
                                                        $ln = $resident->basic_info['last_name'] ?? '';
                                                        $ri = strtoupper(substr($fn, 0, 1) . substr($ln, 0, 1)) ?: 'R';
                                                    @endphp
                                                    <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg border border-slate-100">
                                                        <div class="flex items-center gap-3">
                                                            <div class="h-8 w-8 rounded-full bg-slate-200 flex items-center justify-center text-slate-600 text-xs font-medium shrink-0">
                                                                {{ $ri }}
                                                            </div>
                                                            <div>
                                                                <p class="text-sm font-medium text-slate-900">{{ trim($fn . ' ' . $ln) ?: 'Unnamed' }}</p>
                                                                @if(!empty($resident->placement_info['room_number']))
                                                                    <p class="text-xs text-slate-500">Room {{ $resident->placement_info['room_number'] }}</p>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <form method="POST" action="{{ route('admin.buildings.residents.assign', [$building->id, $resident->id]) }}">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit"
                                                                class="inline-flex items-center gap-1 px-3 py-1 border border-slate-200 rounded-lg text-xs hover:bg-slate-100 transition">
                                                                <i class="fas fa-plus text-xs" aria-hidden="true"></i> Assign
                                                            </button>
                                                        </form>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    {{-- In other buildings --}}
                                    @if($otherBuilding->isNotEmpty())
                                        <div>
                                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide mb-2">In Other Buildings</p>
                                            <div class="space-y-2">
                                                @foreach($otherBuilding as $resident)
                                                    @php
                                                        $fn = $resident->basic_info['first_name'] ?? '';
                                                        $ln = $resident->basic_info['last_name'] ?? '';
                                                        $ri = strtoupper(substr($fn, 0, 1) . substr($ln, 0, 1)) ?: 'R';
                                                    @endphp
                                                    <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg border border-slate-100 opacity-60">
                                                        <div class="flex items-center gap-3">
                                                            <div class="h-8 w-8 rounded-full bg-slate-200 flex items-center justify-center text-slate-600 text-xs font-medium shrink-0">
                                                                {{ $ri }}
                                                            </div>
                                                            <div>
                                                                <p class="text-sm font-medium text-slate-900">{{ trim($fn . ' ' . $ln) ?: 'Unnamed' }}</p>
                                                                <span class="text-xs border border-slate-200 px-1.5 py-0.5 rounded-full text-slate-500">Another building</span>
                                                            </div>
                                                        </div>
                                                        <form method="POST" action="{{ route('admin.buildings.residents.assign', [$building->id, $resident->id]) }}"
                                                              onsubmit="return confirm('Move this resident to {{ $building->name }}?');">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit"
                                                                class="inline-flex items-center gap-1 px-3 py-1 border border-slate-200 rounded-lg text-xs hover:bg-slate-100 transition">
                                                                Move here
                                                            </button>
                                                        </form>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    @if($bResidents->isEmpty() && $unassigned->isEmpty() && $otherBuilding->isEmpty())
                                        <div class="bg-white border border-slate-100 rounded-xl p-10 text-center shadow-sm">
                                            <i class="fas fa-users text-4xl text-slate-300 mb-3" aria-hidden="true"></i>
                                            <p class="text-slate-500">No residents available to assign.</p>
                                        </div>
                                    @endif

                                </div>
                            </div>
                        </div>
                    </template>
                @endforeach
            </div>
        </div>
    </div>

    {{-- BUILDING FORM MODAL --}}
    <div x-show="showBuildingForm" x-cloak x-transition
        @click.self="closeBuildingForm()"
        role="dialog" aria-modal="true" aria-labelledby="building-form-title"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4">
        <div class="bg-white w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-2xl shadow-xl p-6">
            <div class="mb-6">
                <h2 id="building-form-title" class="text-xl font-semibold text-slate-900"
                    x-text="editingBuildingId ? 'Edit Building' : 'Add Building'"></h2>
                <p class="text-sm text-slate-500 mt-1"
                    x-text="editingBuildingId ? 'Update building details' : 'Create a new building or location'"></p>
            </div>
            <form method="POST"
                :action="editingBuildingId ? `/admin/buildings/${editingBuildingId}` : `/admin/buildings`"
                class="space-y-4"
                @submit="submitting = true">
                @csrf
                <template x-if="editingBuildingId">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label for="building-name" class="block text-sm font-medium">Building Name *</label>
                        <input id="building-name" type="text" name="name" x-model="buildingForm.name" required
                            placeholder="e.g. Building A"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300">
                    </div>
                    <div class="space-y-2">
                        <label for="building-code" class="block text-sm font-medium">Short Code *</label>
                        <input id="building-code" type="text" name="code" x-model="buildingForm.code" required maxlength="5"
                            placeholder="e.g. A"
                            @input="buildingForm.code = buildingForm.code.toUpperCase()"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300">
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="building-description" class="block text-sm font-medium">Description</label>
                    <textarea id="building-description" name="description" x-model="buildingForm.description" rows="2"
                        placeholder="Brief description of this building..."
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300 min-h-[70px]"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label for="building-capacity" class="block text-sm font-medium">Capacity / Rooms</label>
                        <input id="building-capacity" type="number" name="capacity" x-model="buildingForm.capacity" min="1"
                            placeholder="e.g. 20"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300">
                    </div>
                    <div class="space-y-2">
                        <label for="building-address" class="block text-sm font-medium">Address / Location</label>
                        <input id="building-address" type="text" name="address" x-model="buildingForm.address"
                            placeholder="e.g. 12 Main Street"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300">
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="building-notes" class="block text-sm font-medium">Notes</label>
                    <textarea id="building-notes" name="notes" x-model="buildingForm.notes" rows="2"
                        placeholder="Any additional notes..."
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300 min-h-[60px]"></textarea>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                    <button type="button" @click="closeBuildingForm()"
                        class="px-4 py-2 border border-slate-200 rounded-lg hover:bg-slate-50 transition text-sm font-medium">Cancel</button>
                    <button type="submit" :disabled="submitting"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-lg transition text-sm font-medium disabled:opacity-60">
                        <svg x-show="submitting" class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                        </svg>
                        <span x-text="editingBuildingId ? 'Update Building' : 'Create Building'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- STAFF ASSIGN MODAL --}}
    <div x-show="showStaffAssign" x-cloak x-transition
        @click.self="closeStaffAssign()"
        role="dialog" aria-modal="true" aria-labelledby="staff-assign-title"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4">
        <div class="bg-white w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-2xl shadow-xl p-6">
            <div class="mb-6">
                <h2 id="staff-assign-title" class="text-xl font-semibold text-slate-900">Assign Staff</h2>
                <p class="text-sm text-slate-500 mt-1">Select a staff member and configure their shift</p>
            </div>
            <form method="POST" :action="`/admin/buildings/${assignBuildingId}/assignments`"
                class="space-y-4" @submit="submitting = true">
                @csrf

                <div class="space-y-2">
                    <label for="staff-user" class="block text-sm font-medium">Staff Member *</label>
                    <select id="staff-user" name="user_id" x-model="staffForm.user_id" required
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300">
                        <option value="">Select staff member</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label for="staff-role" class="block text-sm font-medium">Role in Building</label>
                    <select id="staff-role" name="role_in_building" x-model="staffForm.role_in_building"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300">
                        <option value="">Select a role (optional)</option>
                        @foreach($buildingRoles as $role)
                            <option value="{{ $role }}">{{ $role }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label for="staff-shift" class="block text-sm font-medium">Shift *</label>
                    <select id="staff-shift" name="shift" x-model="staffForm.shift"
                        @change="applyStaffShiftTimes()"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300">
                        <option value="day">Day (9:00 AM – 9:00 PM)</option>
                        <option value="night">Night (9:00 PM – 9:00 AM)</option>
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2 -mb-1">
                        <p class="text-xs text-slate-500">Times are pre-filled from the selected shift — adjust if needed.</p>
                    </div>
                    <div class="space-y-2">
                        <label for="shift-start" class="block text-sm font-medium">Start Time</label>
                        <input id="shift-start" type="time" name="shift_start_time" x-model="staffForm.shift_start_time"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300">
                    </div>
                    <div class="space-y-2">
                        <label for="shift-end" class="block text-sm font-medium">End Time</label>
                        <input id="shift-end" type="time" name="shift_end_time" x-model="staffForm.shift_end_time"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300">
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                    <button type="button" @click="closeStaffAssign()"
                        class="px-4 py-2 border border-slate-200 rounded-lg hover:bg-slate-50 transition text-sm font-medium">Cancel</button>
                    <button type="submit" :disabled="submitting || !staffForm.user_id"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-lg transition text-sm font-medium disabled:opacity-60">
                        <svg x-show="submitting" class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                        </svg>
                        Assign Staff
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- DELETE CONFIRM MODAL --}}
    <div x-show="showDeleteConfirm" x-cloak x-transition
        @click.self="closeDeleteConfirm()"
        role="dialog" aria-modal="true" aria-labelledby="delete-confirm-title"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4">
        <div class="bg-white w-full max-w-sm rounded-2xl shadow-xl p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="p-2 bg-red-50 rounded-full">
                    <i class="fas fa-triangle-exclamation text-red-500" aria-hidden="true"></i>
                </div>
                <h2 id="delete-confirm-title" class="text-lg font-semibold text-slate-900">Delete Building</h2>
            </div>
            <p class="text-sm text-slate-600 mb-6">
                Are you sure you want to delete this building? Staff assignments will also be removed.
            </p>
            <div class="flex justify-end gap-3">
                <button type="button" @click="closeDeleteConfirm()"
                    class="px-4 py-2 border border-slate-200 rounded-lg hover:bg-slate-50 transition text-sm font-medium">
                    Cancel
                </button>
                <form method="POST" :action="`/admin/buildings/${deleteBuildingId}`">
                    @csrf
                    <input type="hidden" name="_method" value="DELETE">
                    <button type="submit"
                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition text-sm font-medium">
                        Delete Building
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('buildingManager', () => ({
            // State
            selectedBuildingId: null,
            showBuildingForm:   false,
            editingBuildingId:  null,
            showStaffAssign:    false,
            assignBuildingId:   null,
            showDeleteConfirm:  false,
            deleteBuildingId:   null,
            submitting:         false,

            // Buildings data (slim) — used by openEdit()
            buildings: @json($buildingsForJs),

            buildingForm: {
                name: '', code: '', description: '',
                capacity: '', address: '', notes: ''
            },

            // Pre-fill times for each shift
            shiftTimes: {
                day:   { start: '09:00', end: '21:00' },
                night: { start: '21:00', end: '09:00' },
            },

            staffForm: {
                user_id:          '',
                role_in_building: '',
                shift:            'day',
                shift_start_time: '09:00',
                shift_end_time:   '21:00',
            },

            applyStaffShiftTimes() {
                const t = this.shiftTimes[this.staffForm.shift]
                if (!t) return
                this.staffForm.shift_start_time = t.start
                this.staffForm.shift_end_time   = t.end
            },

            init() {
                // ESC key to close any open modal
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape') {
                        if (this.showBuildingForm)   this.closeBuildingForm()
                        if (this.showStaffAssign)    this.closeStaffAssign()
                        if (this.showDeleteConfirm)  this.closeDeleteConfirm()
                    }
                })

                // Restore selected building from URL
                const params = new URLSearchParams(window.location.search)
                const bid = params.get('building')
                if (bid && !isNaN(parseInt(bid))) {
                    this.selectedBuildingId = parseInt(bid)
                }
            },

            selectBuilding(id) {
                this.selectedBuildingId = this.selectedBuildingId === id ? null : id

                // Update URL without reload
                const url = new URL(window.location)
                if (this.selectedBuildingId === null) {
                    url.searchParams.delete('building')
                } else {
                    url.searchParams.set('building', this.selectedBuildingId)
                }
                window.history.replaceState({}, '', url)
            },

            openCreate() {
                this.editingBuildingId = null
                this.resetBuildingForm()
                this.showBuildingForm = true
            },

            openEdit(id) {
                const b = this.buildings.find(b => b.id === id)
                if (!b) return
                this.editingBuildingId = id
                this.buildingForm = {
                    name:        b.name || '',
                    code:        b.code || '',
                    description: b.description || '',
                    capacity:    b.capacity || '',
                    address:     b.address || '',
                    notes:       b.notes || '',
                }
                this.showBuildingForm = true
            },

            closeBuildingForm() {
                this.showBuildingForm = false
                this.resetBuildingForm()
            },

            resetBuildingForm() {
                this.submitting = false
                this.editingBuildingId = null
                this.buildingForm = { name: '', code: '', description: '', capacity: '', address: '', notes: '' }
            },

            openStaffAssign(buildingId) {
                this.assignBuildingId = buildingId
                this.resetStaffForm()
                this.showStaffAssign  = true
            },

            closeStaffAssign() {
                this.showStaffAssign = false
                this.resetStaffForm()
            },

            resetStaffForm() {
                this.submitting = false
                this.staffForm = {
                    user_id: '', role_in_building: '',
                    shift: 'day', shift_start_time: '09:00', shift_end_time: '21:00',
                }
            },

            confirmDelete(id) {
                this.deleteBuildingId  = id
                this.showDeleteConfirm = true
            },

            closeDeleteConfirm() {
                this.showDeleteConfirm = false
                this.deleteBuildingId  = null
            },
        }))
    })
</script>

@endsection