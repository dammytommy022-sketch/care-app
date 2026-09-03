@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-50">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Residents</h1>
            <p class="text-slate-500 mt-1">{{ $residents->total() }} residents in your care home</p>
        </div>

        <button onclick="openResidentModal()"
            class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 rounded-lg flex items-center gap-2">
            <i class="fas fa-plus text-sm"></i>
            Add Resident
        </button>
    </div>

    {{-- FILTERS --}}
    <form method="GET" class="bg-white rounded-xl border border-slate-100 p-4 mb-6">
        <div class="flex flex-col sm:flex-row gap-4">

            {{-- SEARCH --}}
            <div class="relative flex-1">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                <input 
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search by name or room..."
                    class="pl-10 border border-slate-200 rounded-lg px-4 py-2 w-full"
                >
            </div>

            {{-- STATUS FILTER --}}
            <select name="status" class="border border-slate-200 rounded-lg px-3 py-2 w-40">
                <option value="all">All Status</option>
                <option value="active" @selected(request('status') == 'active')>Active</option>
                <option value="hospital" @selected(request('status') == 'hospital')>In Hospital</option>
                <option value="discharged" @selected(request('status') == 'discharged')>Discharged</option>
            </select>

            {{-- MOBILITY FILTER --}}
            <select name="mobility" class="border border-slate-200 rounded-lg px-3 py-2 w-44">
                <option value="all">All Mobility</option>
                <option value="independent" @selected(request('mobility') == 'independent')>Independent</option>
                <option value="needs_assistance" @selected(request('mobility') == 'needs_assistance')>Needs Assistance</option>
                <option value="wheelchair" @selected(request('mobility') == 'wheelchair')>Wheelchair</option>
                <option value="bedbound" @selected(request('mobility') == 'bedbound')>Bedbound</option>
            </select>

            <button class="px-4 py-2 border rounded-lg hover:bg-slate-50">
                Filter
            </button>
        </div>
    </form>

    {{-- GRID --}}
    @if ($residents->count() == 0)
        <div class="text-center py-16">
            <i class="fas fa-users text-5xl text-slate-300 mb-4"></i>
            <h3 class="text-lg font-medium text-slate-900 mb-2">No residents found</h3>
            <p class="text-slate-500 mb-6">
                Try adjusting filters or add your first resident
            </p>

            <button onclick="openResidentModal()"
                class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 rounded-lg">
                Add First Resident
            </button>
        </div>

    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

            @foreach ($residents as $resident)
                <div class="bg-white border border-slate-100 rounded-xl p-4 hover:shadow transition">
                    <a href="{{ route('residents.show', $resident) }}">
                        <div class="flex items-start gap-4">
                            <div class="transition-all">
                                {{-- AVATAR --}}
                                <div class="h-14 w-14 rounded-full bg-slate-200 flex items-center justify-center font-bold bg-gradient-to-br from-slate-100 to-slate-200 text-slate-600 font-medium">
                                    {{ strtoupper(substr($resident->basic_info['first_name'], 0, 1)).strtoupper(substr($resident->basic_info['last_name'], 0, 1)) }}
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                {{-- NAME --}}
                                

                                <div class="flex flex-wrap gap-2">
                                    <h3 class="font-semibold text-slate-900 text-lg">
                                        {{ $resident->basic_info['first_name'] }} {{ $resident->basic_info['last_name'] }}
                                    </h3>
                                    <span class="px-3 py-1 text-xs rounded-full bg-emerald-50 text-emerald-700 shadow-sm font-medium items-center justify-center">
                                        {{ ucfirst($resident->status) }}
                                    </span>
                                
                                </div>

                                <div class="flex items-start gap-2">
                                    {{-- Age --}}
                                    <p class="text-sm text-slate-500">
                                        <i class="fas fa-user mr-1"></i>
                                        {{ 
                                            !empty($resident->basic_info['date_of_birth']) 
                                                ? \Carbon\Carbon::parse($resident->basic_info['date_of_birth'])->age . 'yrs.' 
                                                : '—' 
                                        }}
                                    </p>
                                    {{-- BUILDING & ROOM --}}
                                    <p class="flex-1 min-w-0 text-sm text-slate-500 truncate">
                                        <i class="fas fa-location mr-1"></i>
                                        @if ($resident->building)
                                            {{ $resident->building->name }}@if (!empty($resident->placement_info['room_number'])) &middot; Room {{ $resident->placement_info['room_number'] }}@endif
                                        @elseif (!empty($resident->placement_info['room_number']))
                                            Room {{ $resident->placement_info['room_number'] }}
                                        @else
                                            —
                                        @endif
                                    </p>
                                </div>
                                {{-- TAGS --}}
                                <div class="flex flex-wrap gap-2 mt-3">
                                    <span class="px-2 py-1 text-xs rounded bg-blue-50 text-blue-700">
                                        <i class="fas fa-chats mr-1"></i>
                                        {{ ucfirst(str_replace('_',' ',$resident->medical_info['mobility_level'] ?? 'N/A')) }}
                                    </span>
                                    <span class="px-2 py-1 text-xs rounded bg-slate-100">
                                        @php
                                            $conditions = json_decode($resident->medical_info['medical_conditions'] ?? '[]', true);
                                            $count = is_array($conditions) ? count($conditions) : 0;
                                        @endphp

                                        @if ($count === 0)
                                            No condition
                                        @elseif ($count === 1)
                                            1 condition
                                        @else
                                            {{ $count }} conditions
                                        @endif

                                    </span>

                                    
                                </div>



                            </div>
                        </div>
                    </a>
                    

                    

                    

                    

                    {{-- ACTIONS --}}
                    <!-- <div class="mt-4 flex justify-between text-sm">
                        <a href="{{ route('residents.show', $resident) }}" class="text-slate-700 hover:underline">
                            <i class="fas fa-eye"></i> View
                        </a>

                        <button onclick="editResident({{ $resident->id }})"
                            class="text-blue-600 hover:underline">
                            <i class="fas fa-pen"></i> Edit
                        </button>

                        <a href="{{ route('residents.assign', $resident) }}"
                            class="text-green-600 hover:underline">
                            <i class="fas fa-user"></i> Assign
                        </a>
                    </div> -->
                </div>
            @endforeach

        </div>
    @endif

    {{-- PAGINATION --}}
    <div class="mt-8">
        {{ $residents->links() }}
    </div>

</div>
</div>
@endsection
