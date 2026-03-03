@extends('layouts.app')

@section('content')

<div
    x-data="profileManager()"
    class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-50"
>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- HEADER --}}
        <div class="mb-8">
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">My Profile</h1>
            <p class="text-slate-500 mt-1">Manage your personal information</p>
        </div>

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div
                x-data="{ show: true }"
                x-show="show"
                class="mb-6 p-4 rounded-lg bg-green-50 border border-green-200 text-green-800 flex justify-between items-center"
            >
                <span>{{ session('success') }}</span>
                <button @click="show = false" class="text-green-600 hover:text-green-900">✕</button>
            </div>
        @endif

        {{-- PROFILE CARD --}}
        <div class="bg-white border border-slate-100 rounded-xl shadow-sm mb-6">

            {{-- CARD HEADER --}}
            <div class="p-6 border-b border-slate-100">
                <div class="flex items-center justify-between">

                    {{-- Avatar + Name --}}
                    <div class="flex items-center gap-4">

                        {{-- Avatar --}}
                        <div class="h-16 w-16 rounded-full ring-2 ring-slate-100
                                    bg-gradient-to-br from-slate-100 to-slate-200
                                    flex items-center justify-center
                                    text-slate-600 text-xl font-medium shrink-0">
                            {{ strtoupper(substr(auth()->user()->name ?? auth()->user()->email, 0, 1)) }}
                            @if(str_contains(auth()->user()->name ?? '', ' '))
                                {{ strtoupper(substr(explode(' ', auth()->user()->name)[1], 0, 1)) }}
                            @endif
                        </div>

                        {{-- Name & Badges --}}
                        <div>
                            <h2 class="text-xl font-semibold text-slate-900">
                                {{ auth()->user()->name ?? 'User' }}
                            </h2>
                            <div class="flex flex-wrap gap-2 mt-1">

                                @php
                                    $positionColors = [
                                        'admin_staff'     => 'bg-purple-100 text-purple-700',
                                        'manager'         => 'bg-blue-100 text-blue-700',
                                        'team_leader'     => 'bg-cyan-100 text-cyan-700',
                                        'support_worker'  => 'bg-emerald-100 text-emerald-700',
                                    ];
                                    $positionLabels = [
                                        'admin_staff'     => 'Administrator',
                                        'manager'         => 'Manager',
                                        'team_leader'     => 'Team Leader',
                                        'support_worker'  => 'Support Worker',
                                    ];
                                    $position = auth()->user()->profile['position'] ?? null;
                                @endphp

                                @if($position)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $positionColors[$position] ?? 'bg-slate-100 text-slate-700' }}">
                                        {{ $positionLabels[$position] ?? ucfirst($position) }}
                                    </span>
                                @endif

                                @if(auth()->user()->role === 'admin')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-purple-50 text-purple-600 border border-purple-200">
                                        <i class="fas fa-shield-halved text-xs"></i>
                                        System Admin
                                    </span>
                                @endif

                            </div>
                        </div>
                    </div>

                    {{-- Edit Button (view mode only) --}}
                    <button
                        x-show="!isEditing"
                        @click="isEditing = true"
                        class="inline-flex items-center gap-2 px-4 py-2 border border-slate-200 rounded-lg text-sm font-medium hover:bg-slate-50 transition"
                    >
                        <i class="fas fa-pencil text-xs"></i>
                        Edit Profile
                    </button>

                </div>
            </div>

            {{-- CARD BODY --}}
            <div class="p-6">

                {{-- ======================== --}}
                {{-- EDIT MODE               --}}
                {{-- ======================== --}}
                <form
                    x-show="isEditing"
                    x-transition
                    method="POST"
                    action="{{ route('profile.update') }}"
                    class="space-y-5"
                    @submit="submitting = true"
                >
                    @csrf
                    @method('PUT')

                    {{-- Full Name --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-medium">Full Name</label>
                        <input
                            type="text"
                            name="name"
                            x-model="form.name"
                            placeholder="Your full name"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                        >
                    </div>

                    {{-- Phone --}}
                    <div class="space-y-2">
                        <label class="block text-sm font-medium">Phone Number</label>
                        <input
                            type="text"
                            name="phone"
                            x-model="form.phone"
                            placeholder="+44 7700 900000"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                        >
                    </div>

                    {{-- Position + Department --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div class="space-y-2">
                            <label class="block text-sm font-medium">Position</label>
                            <select
                                name="position"
                                x-model="form.position"
                                class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                            >
                                <option value="admin_staff">Administrator</option>
                                <option value="manager">Manager</option>
                                <option value="team_leader">Team Leader</option>
                                <option value="support_worker">Support Worker</option>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-medium">Department</label>
                            <select
                                name="department"
                                x-model="form.department"
                                class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                            >
                                <option value="nursing">Nursing</option>
                                <option value="care">Care</option>
                                <option value="administration">Administration</option>
                                <option value="therapy">Therapy</option>
                                <option value="maintenance">Maintenance</option>
                            </select>
                        </div>

                    </div>

                    {{-- Shift + Start Date --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div class="space-y-2">
                            <label class="block text-sm font-medium">Primary Shift</label>
                            <select
                                name="shift"
                                x-model="form.shift"
                                class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                            >
                                <option value="morning">Morning</option>
                                <option value="afternoon">Afternoon</option>
                                <option value="night">Night</option>
                                <option value="flexible">Flexible</option>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-medium">Start Date</label>
                            <input
                                type="date"
                                name="start_date"
                                x-model="form.start_date"
                                class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                            >
                        </div>

                    </div>

                    {{-- Shift Start + End Times --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div class="space-y-2">
                            <label class="block text-sm font-medium">Shift Start Time</label>
                            <input
                                type="time"
                                name="shift_start_time"
                                x-model="form.shift_start_time"
                                class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                            >
                        </div>

                        <div class="space-y-2">
                            <label class="block text-sm font-medium">Shift End Time</label>
                            <input
                                type="time"
                                name="shift_end_time"
                                x-model="form.shift_end_time"
                                class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                            >
                        </div>

                    </div>

                    {{-- Form Footer --}}
                    <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                        <button
                            type="button"
                            @click="cancelEdit()"
                            class="px-4 py-2 border border-slate-200 rounded-lg hover:bg-slate-50 transition text-sm font-medium"
                        >
                            Cancel
                        </button>

                        <button
                            type="submit"
                            :disabled="submitting"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-lg transition text-sm font-medium disabled:opacity-60"
                        >
                            <svg x-show="submitting" class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                            </svg>
                            <i x-show="!submitting" class="fas fa-floppy-disk text-xs"></i>
                            Save Changes
                        </button>
                    </div>

                </form>

                {{-- ======================== --}}
                {{-- VIEW MODE               --}}
                {{-- ======================== --}}
                <div x-show="!isEditing" x-transition class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        {{-- Email --}}
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-slate-100 rounded-lg shrink-0">
                                <i class="fas fa-envelope text-slate-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500">Email</p>
                                <p class="text-sm font-medium text-slate-900">{{ auth()->user()->email }}</p>
                            </div>
                        </div>

                        {{-- Phone --}}
                        @if(auth()->user()->profile['phone'] ?? null)
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-slate-100 rounded-lg shrink-0">
                                    <i class="fas fa-phone text-slate-600 text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-500">Phone</p>
                                    <p class="text-sm font-medium text-slate-900">{{ auth()->user()->profile['phone'] }}</p>
                                </div>
                            </div>
                        @endif

                        {{-- Department --}}
                        @if(auth()->user()->profile['department'] ?? null)
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-slate-100 rounded-lg shrink-0">
                                    <i class="fas fa-building text-slate-600 text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-500">Department</p>
                                    <p class="text-sm font-medium text-slate-900 capitalize">{{ auth()->user()->profile['department'] }}</p>
                                </div>
                            </div>
                        @endif

                        {{-- Shift --}}
                        @if(auth()->user()->profile['shift'] ?? null)
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-slate-100 rounded-lg shrink-0">
                                    <i class="fas fa-clock text-slate-600 text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-500">Primary Shift</p>
                                    <p class="text-sm font-medium text-slate-900 capitalize">{{ auth()->user()->profile['shift'] }}</p>
                                </div>
                            </div>
                        @endif

                        {{-- Start Date --}}
                        @if(auth()->user()->profile['start_date'] ?? null)
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-slate-100 rounded-lg shrink-0">
                                    <i class="fas fa-calendar text-slate-600 text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-500">Start Date</p>
                                    <p class="text-sm font-medium text-slate-900">
                                        {{ \Carbon\Carbon::parse(auth()->user()->profile['start_date'])->format('F d, Y') }}
                                    </p>
                                </div>
                            </div>
                        @endif

                        {{-- Shift Hours --}}
                        @if((auth()->user()->profile['shift_start_time'] ?? null) && (auth()->user()->profile['shift_end_time'] ?? null))
                            <div class="flex items-center gap-3 md:col-span-2">
                                <div class="p-2 bg-blue-100 rounded-lg shrink-0">
                                    <i class="fas fa-clock text-blue-600 text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-500">Shift Hours</p>
                                    <p class="text-sm font-medium text-slate-900">
                                        {{ auth()->user()->profile['shift_start_time'] }} - {{ auth()->user()->profile['shift_end_time'] }}
                                    </p>
                                </div>
                            </div>
                        @endif

                    </div>
                </div>

            </div>
        </div>

        {{-- ACCOUNT INFO CARD --}}
        <div class="bg-white border border-slate-100 rounded-xl shadow-sm">
            <div class="p-6 border-b border-slate-100">
                <h3 class="text-lg font-semibold text-slate-900">Account Information</h3>
            </div>
            <div class="p-6 space-y-0">

                <div class="flex items-center justify-between py-3">
                    <span class="text-sm text-slate-600">Account Created</span>
                    <span class="text-sm font-medium text-slate-900">
                        {{ auth()->user()->created_at->format('F d, Y') }}
                    </span>
                </div>

                <div class="flex items-center justify-between py-3 border-t border-slate-100">
                    <span class="text-sm text-slate-600">System Role</span>
                    @if(auth()->user()->role === 'admin')
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-purple-50 text-purple-600 border border-purple-200">
                            Administrator
                        </span>
                    @else
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-slate-50 text-slate-600 border border-slate-200">
                            User
                        </span>
                    @endif
                </div>

                <div class="flex items-center justify-between py-3 border-t border-slate-100">
                    <span class="text-sm text-slate-600">Last Login</span>
                    <span class="text-sm font-medium text-slate-900">
                        {{ auth()->user()->last_login_at 
                            ? \Carbon\Carbon::parse(auth()->user()->last_login_at)->format('F d, Y h:i A') 
                            : 'N/A' }}
                    </span>
                </div>

            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('profileManager', () => ({
            isEditing: false,
            submitting: false,

            form: {
                name:             '{{ auth()->user()->name ?? '' }}',
                phone:            '{{ auth()->user()->profile['phone'] ?? '' }}',
                position:         '{{ auth()->user()->profile['position'] ?? 'support_worker' }}',
                department:       '{{ auth()->user()->profile['department'] ?? 'care' }}',
                shift:            '{{ auth()->user()->profile['shift'] ?? 'morning' }}',
                shift_start_time: '{{ auth()->user()->profile['shift_start_time'] ?? '' }}',
                shift_end_time:   '{{ auth()->user()->profile['shift_end_time'] ?? '' }}',
                start_date:       '{{ auth()->user()->profile['start_date'] ?? '' }}',
            },

            cancelEdit() {
                this.isEditing = false
                this.submitting = false
                // Reset form back to original values
                this.form = {
                    name:             '{{ auth()->user()->name ?? '' }}',
                    phone:            '{{ auth()->user()->profile['phone'] ?? '' }}',
                    position:         '{{ auth()->user()->profile['position'] ?? 'support_worker' }}',
                    department:       '{{ auth()->user()->profile['department'] ?? 'care' }}',
                    shift:            '{{ auth()->user()->profile['shift'] ?? 'morning' }}',
                    shift_start_time: '{{ auth()->user()->profile['shift_start_time'] ?? '' }}',
                    shift_end_time:   '{{ auth()->user()->profile['shift_end_time'] ?? '' }}',
                    start_date:       '{{ auth()->user()->profile['start_date'] ?? '' }}',
                }
            }
        }))
    })
</script>

@endsection