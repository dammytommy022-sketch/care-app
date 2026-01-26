@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6 space-y-6">

    {{-- Header --}}
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Residents</h1>
            <p class="text-sm text-slate-500">
                {{ $residents->total() }} residents
            </p>
        </div>

         
        <button onclick="openResidentModal()"
            class="px-4 py-2 bg-slate-900 text-white rounded">
            + Add Resident
        </button>
        
    </div>

    {{-- Search --}}
    <form method="GET" class="flex gap-3">
        <input
            type="text"
            name="search"
            value="{{ $search }}"
            placeholder="Search name or room..."
            class="w-full border border-slate-200 rounded-lg px-4 py-2"
        >
        <button class="px-4 py-2 border rounded-lg">Search</button>
    </form>

    {{-- Table --}}
    <div class="bg-white border rounded-xl overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-100 text-slate-600">
                <tr>
                    <th class="p-3 text-left">S/N</th>
                    <th class="p-3 text-left">Name</th>
                    <th class="p-3 text-left">Room</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-left">Mobility</th>
                    <th class="p-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $sn = ($residents->currentPage() - 1) * $residents->perPage() + 1;
                @endphp
                @forelse ($residents as $resident)
                <tr class="border-t">
                    <td class="p-3 font-medium">
                        {{ $sn++ }}
                    </td>
                    <td class="p-3 font-medium">
                        {{ $resident->basic_info['first_name'] }} {{ $resident->basic_info['last_name'] }}
                    </td>
                    <td class="p-3">{{ $resident->placement_info['room_number'] ?? '—' }}</td>
                    <td class="p-3">
                        <span class="px-2 py-1 rounded text-xs bg-slate-100">
                            {{ ucfirst($resident->status) }}
                        </span>
                    </td>
                    <td class="p-3">{{ ucfirst(str_replace('_',' ',$resident->medical_info['mobility_level'])) }}</td>
                    <td class="p-3 text-right">
                        <a href="{{ route('residents.show', $resident) }}"
                           class="text-slate-700 hover:underline">
                                <i class="fas fa-eye"></i> View
                        </a>
                        |
                        <button
                            onclick="editResident({{ $resident->id }})"
                            class="text-blue-600 text-sm">
                            <i class="fas fa-pen"></i>Edit
                        </button>
                        |
                        <a
                            href="{{ route('residents.assign', $resident) }}"
                            class="text-green-600 text-sm">
                           <i class="fas fa-user"></i> Assign
                        </a>
                    </td>
                    
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-6 text-center text-slate-500">
                        No residents found
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    {{ $residents->links() }}

</div>


@endsection

