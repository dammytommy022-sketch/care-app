@extends('layouts.app')

@section('content')

@php
    $positionColors = [
        'admin_staff'    => 'bg-purple-100 text-purple-700 border-purple-200',
        'manager'        => 'bg-blue-100 text-blue-700 border-blue-200',
        'team_leader'    => 'bg-cyan-100 text-cyan-700 border-cyan-200',
        'support_worker' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
    ];

    $positionLabels = [
        'admin_staff'    => 'Administrator',
        'manager'        => 'Manager',
        'team_leader'    => 'Team Leader',
        'support_worker' => 'Support Worker',
    ];

    $departmentColors = [
        'nursing'        => 'bg-pink-50 text-pink-700',
        'care'           => 'bg-blue-50 text-blue-700',
        'administration' => 'bg-slate-50 text-slate-700',
        'therapy'        => 'bg-green-50 text-green-700',
        'maintenance'    => 'bg-amber-50 text-amber-700',
    ];

    // Group users by position
    $staffByPosition = $users->groupBy(fn($u) => $u->profile['position'] ?? 'support_worker');
    $activeStaff     = $users->filter(fn($u) => $u->is_active !== false)->count();

    // Slim staff data for the edit modal (Alpine)
    $staffForJs = $users->map(fn($u) => [
        'id'                 => $u->id,
        'name'               => $u->name,
        'email'              => $u->email,
        'role'               => $u->role,
        'position'           => $u->profile['position'] ?? 'support_worker',
        'department'         => $u->profile['department'] ?? '',
        'shift'              => $u->profile['shift'] ?? '',
        'shift_start_time'   => $u->profile['shift_start_time'] ?? '',
        'shift_end_time'     => $u->profile['shift_end_time'] ?? '',
        'bypass_shift_check' => (bool) ($u->profile['bypass_shift_check'] ?? false),
    ])->values();
@endphp

<div
    x-data="staffManager()"
    class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-50"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- SUCCESS / ERROR MESSAGES --}}
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show"
                class="mb-6 p-4 rounded-lg bg-green-50 border border-green-200 text-green-800 flex justify-between items-center">
                <span>{{ session('success') }}</span>
                <button @click="show = false" class="text-green-600 hover:text-green-900">✕</button>
            </div>
        @endif

        @if(session('error'))
            <div x-data="{ show: true }" x-show="show"
                class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200 text-red-800 flex justify-between items-center">
                <span>{{ session('error') }}</span>
                <button @click="show = false" class="text-red-600 hover:text-red-900">✕</button>
            </div>
        @endif

        {{-- HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Staff Management</h1>
                <p class="text-slate-500 mt-1">{{ $activeStaff }} active staff members</p>
            </div>

            <button
                @click="showInviteModal = true"
                class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-lg shadow transition hover:scale-105 active:scale-95"
            >
                <i class="fas fa-user-plus text-sm"></i>
                Invite Staff
            </button>
        </div>

        {{-- STATS --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">

            <div class="bg-white border border-slate-100 rounded-xl p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Administrators</p>
                        <p class="text-2xl font-bold text-slate-900 mt-1">
                            {{ $staffByPosition->get('admin_staff', collect())->count() }}
                        </p>
                    </div>
                    <div class="p-3 bg-purple-50 rounded-xl">
                        <i class="fas fa-shield-halved text-purple-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-slate-100 rounded-xl p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Managers</p>
                        <p class="text-2xl font-bold text-slate-900 mt-1">
                            {{ $staffByPosition->get('manager', collect())->count() }}
                        </p>
                    </div>
                    <div class="p-3 bg-blue-50 rounded-xl">
                        <i class="fas fa-briefcase text-blue-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-slate-100 rounded-xl p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Team Leaders</p>
                        <p class="text-2xl font-bold text-slate-900 mt-1">
                            {{ $staffByPosition->get('team_leader', collect())->count() }}
                        </p>
                    </div>
                    <div class="p-3 bg-cyan-50 rounded-xl">
                        <i class="fas fa-users text-cyan-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-slate-100 rounded-xl p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Support Workers</p>
                        <p class="text-2xl font-bold text-slate-900 mt-1">
                            {{ $staffByPosition->get('support_worker', collect())->count() }}
                        </p>
                    </div>
                    <div class="p-3 bg-emerald-50 rounded-xl">
                        <i class="fas fa-users text-emerald-600"></i>
                    </div>
                </div>
            </div>

        </div>

        {{-- STAFF LIST --}}
        @if($users->isEmpty())
            {{-- Empty State --}}
            <div class="bg-white border border-slate-100 rounded-xl p-12 text-center shadow-sm">
                <i class="fas fa-users text-4xl text-slate-300 mb-4"></i>
                <h3 class="text-lg font-medium text-slate-900 mb-2">No staff members yet</h3>
                <p class="text-slate-500 mb-4">Invite your first team member to get started</p>
                <button
                    @click="showInviteModal = true"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-lg shadow transition"
                >
                    <i class="fas fa-user-plus text-sm"></i>
                    Invite Staff Member
                </button>
            </div>

        @else
            <div class="space-y-8">

                {{-- ADMINISTRATORS --}}
                @if($staffByPosition->has('admin_staff') && $staffByPosition->get('admin_staff')->isNotEmpty())
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900 mb-4 flex items-center gap-2">
                            <i class="fas fa-shield-halved text-purple-600"></i>
                            Administrators
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($staffByPosition->get('admin_staff') as $user)
                                @include('staff.partials.staff-card', [
                                    'user'            => $user,
                                    'positionColors'  => $positionColors,
                                    'positionLabels'  => $positionLabels,
                                    'departmentColors'=> $departmentColors,
                                ])
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- MANAGERS --}}
                @if($staffByPosition->has('manager') && $staffByPosition->get('manager')->isNotEmpty())
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900 mb-4 flex items-center gap-2">
                            <i class="fas fa-briefcase text-blue-600"></i>
                            Managers
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($staffByPosition->get('manager') as $user)
                                @include('staff.partials.staff-card', [
                                    'user'            => $user,
                                    'positionColors'  => $positionColors,
                                    'positionLabels'  => $positionLabels,
                                    'departmentColors'=> $departmentColors,
                                ])
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- TEAM LEADERS --}}
                @if($staffByPosition->has('team_leader') && $staffByPosition->get('team_leader')->isNotEmpty())
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900 mb-4 flex items-center gap-2">
                            <i class="fas fa-users text-cyan-600"></i>
                            Team Leaders
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($staffByPosition->get('team_leader') as $user)
                                @include('staff.partials.staff-card', [
                                    'user'            => $user,
                                    'positionColors'  => $positionColors,
                                    'positionLabels'  => $positionLabels,
                                    'departmentColors'=> $departmentColors,
                                ])
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- SUPPORT WORKERS --}}
                @if($staffByPosition->has('support_worker') && $staffByPosition->get('support_worker')->isNotEmpty())
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900 mb-4 flex items-center gap-2">
                            <i class="fas fa-users text-emerald-600"></i>
                            Support Workers
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($staffByPosition->get('support_worker') as $user)
                                @include('staff.partials.staff-card', [
                                    'user'            => $user,
                                    'positionColors'  => $positionColors,
                                    'positionLabels'  => $positionLabels,
                                    'departmentColors'=> $departmentColors,
                                ])
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>
        @endif

    </div>

    {{-- INVITE MODAL --}}
    <div
        x-show="showInviteModal"
        x-cloak
        x-transition
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm"
    >
        <div
            @click.away="showInviteModal = false; resetForm()"
            class="bg-white w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-2xl shadow-xl p-6"
        >
            {{-- Modal Header --}}
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-slate-900">Invite Staff Member</h2>
                <p class="text-sm text-slate-500 mt-1">Send an invitation to join your care home team</p>
            </div>

            {{-- Invite Form --}}
            <form
                method="POST"
                action="{{ route('admin.invite') }}"
                class="space-y-4"
                @submit="submitting = true"
            >
                @csrf

                {{-- Name --}}
                <div class="space-y-2">
                    <label class="block text-sm font-medium">Name *</label>
                    <input
                        type="text"
                        name="name"
                        x-model="form.name"
                        required
                        placeholder="John Smith"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                </div>

                {{-- Email --}}
                <div class="space-y-2">
                    <label class="block text-sm font-medium">Email Address *</label>
                    <input
                        type="email"
                        name="email"
                        x-model="form.email"
                        required
                        placeholder="staff@example.com"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                </div>

                {{-- Position --}}
                <div class="space-y-2">
                    <label class="block text-sm font-medium">Position *</label>
                    <select
                        name="position"
                        x-model="form.position"
                        required
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                        <option value="admin_staff">Administrator</option>
                        <option value="manager">Manager</option>
                        <option value="team_leader">Team Leader</option>
                        <option value="support_worker">Support Worker</option>
                    </select>
                </div>

                {{-- System Role --}}
                <div class="space-y-2">
                    <label class="block text-sm font-medium">System Role *</label>
                    <select
                        name="role"
                        x-model="form.role"
                        required
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                        <option value="admin">Admin (Full Access)</option>
                        <option value="manager">Manager</option>
                        <option value="team_leader">Team Leader</option>
                        <option value="worker">User (Support Worker)</option>
                    </select>
                    <p class="text-xs text-slate-500">Admin role gives full system access. User role has standard permissions.</p>
                </div>

                {{-- Department + Shift --}}
                <div class="grid grid-cols-2 gap-4">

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

                    <div class="space-y-2">
                        <label class="block text-sm font-medium">Primary Shift</label>
                        <select
                            name="shift"
                            x-model="form.shift"
                            @change="applyShiftTimes()"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                        >
                            <option value="day">Day (9:00 AM – 9:00 PM)</option>
                            <option value="night">Night (9:00 PM – 9:00 AM)</option>
                        </select>
                    </div>

                </div>

                {{-- Shift Start + End Times --}}
                <div class="grid grid-cols-2 gap-4">

                    <div class="col-span-2 -mb-1">
                        <p class="text-xs text-slate-500">Times are pre-filled from the selected shift — adjust if needed.</p>
                    </div>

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

                {{-- Bypass Shift Check --}}
                <div class="flex items-center gap-2 p-3 bg-slate-50 rounded-lg">
                    <input
                        type="hidden" name="bypass_shift_check" value="0"
                    >
                    <input
                        type="checkbox"
                        id="bypass_shift_check"
                        name="bypass_shift_check"
                        value="1"
                        x-model="form.bypass_shift_check"
                        class="h-4 w-4 rounded border-slate-300"
                    >
                    <label for="bypass_shift_check" class="text-sm cursor-pointer">
                        Allow access outside shift hours (for managers/supervisors)
                    </label>
                </div>

                {{-- Footer --}}
                <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                    <button
                        type="button"
                        @click="showInviteModal = false; resetForm()"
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
                        Send Invitation
                    </button>
                </div>

            </form>
        </div>
    </div>

    {{-- EDIT MODAL --}}
    <div
        x-show="showEditModal"
        x-cloak
        x-transition
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm"
    >
        <div
            @click.away="closeEdit()"
            class="bg-white w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-2xl shadow-xl p-6"
        >
            {{-- Modal Header --}}
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-slate-900">Edit Staff Member</h2>
                <p class="text-sm text-slate-500 mt-1">Update this team member's details</p>
            </div>

            {{-- Edit Form --}}
            <form
                method="POST"
                :action="`/admin/staff/${editUserId}`"
                class="space-y-4"
                @submit="submitting = true"
            >
                @csrf
                @method('PUT')

                {{-- Name --}}
                <div class="space-y-2">
                    <label class="block text-sm font-medium">Name *</label>
                    <input
                        type="text"
                        name="name"
                        x-model="editForm.name"
                        required
                        placeholder="John Smith"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                </div>

                {{-- Email --}}
                <div class="space-y-2">
                    <label class="block text-sm font-medium">Email Address *</label>
                    <input
                        type="email"
                        name="email"
                        x-model="editForm.email"
                        required
                        placeholder="staff@example.com"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                </div>

                {{-- Position --}}
                <div class="space-y-2">
                    <label class="block text-sm font-medium">Position *</label>
                    <select
                        name="position"
                        x-model="editForm.position"
                        required
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                        <option value="admin_staff">Administrator</option>
                        <option value="manager">Manager</option>
                        <option value="team_leader">Team Leader</option>
                        <option value="support_worker">Support Worker</option>
                    </select>
                </div>

                {{-- System Role --}}
                <div class="space-y-2">
                    <label class="block text-sm font-medium">System Role *</label>
                    <select
                        name="role"
                        x-model="editForm.role"
                        required
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                        <option value="admin">Admin (Full Access)</option>
                        <option value="manager">Manager</option>
                        <option value="team_leader">Team Leader</option>
                        <option value="worker">User (Support Worker)</option>
                    </select>
                    <p class="text-xs text-slate-500">Admin role gives full system access. User role has standard permissions.</p>
                </div>

                {{-- Department + Shift --}}
                <div class="grid grid-cols-2 gap-4">

                    <div class="space-y-2">
                        <label class="block text-sm font-medium">Department</label>
                        <select
                            name="department"
                            x-model="editForm.department"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                        >
                            <option value="nursing">Nursing</option>
                            <option value="care">Care</option>
                            <option value="administration">Administration</option>
                            <option value="therapy">Therapy</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-medium">Primary Shift</label>
                        <select
                            name="shift"
                            x-model="editForm.shift"
                            @change="applyEditShiftTimes()"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                        >
                            <option value="day">Day (9:00 AM – 9:00 PM)</option>
                            <option value="night">Night (9:00 PM – 9:00 AM)</option>
                        </select>
                    </div>

                </div>

                {{-- Shift Start + End Times --}}
                <div class="grid grid-cols-2 gap-4">

                    <div class="col-span-2 -mb-1">
                        <p class="text-xs text-slate-500">Times are pre-filled from the selected shift — adjust if needed.</p>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-medium">Shift Start Time</label>
                        <input
                            type="time"
                            name="shift_start_time"
                            x-model="editForm.shift_start_time"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                        >
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-medium">Shift End Time</label>
                        <input
                            type="time"
                            name="shift_end_time"
                            x-model="editForm.shift_end_time"
                            class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                        >
                    </div>

                </div>

                {{-- Bypass Shift Check --}}
                <div class="flex items-center gap-2 p-3 bg-slate-50 rounded-lg">
                    <input type="hidden" name="bypass_shift_check" value="0">
                    <input
                        type="checkbox"
                        id="edit_bypass_shift_check"
                        name="bypass_shift_check"
                        value="1"
                        x-model="editForm.bypass_shift_check"
                        class="h-4 w-4 rounded border-slate-300"
                    >
                    <label for="edit_bypass_shift_check" class="text-sm cursor-pointer">
                        Allow access outside shift hours (for managers/supervisors)
                    </label>
                </div>

                {{-- Footer --}}
                <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                    <button
                        type="button"
                        @click="closeEdit()"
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
                        Save Changes
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('staffManager', () => ({
            showInviteModal: false,
            showEditModal: false,
            submitting: false,

            // Slim staff records for the edit modal
            staff: @json($staffForJs),
            editUserId: null,

            // Pre-fill times for each primary shift
            shiftTimes: {
                day:   { start: '09:00', end: '21:00' },
                night: { start: '21:00', end: '09:00' },
            },

            form: {
                name:               '',
                email:              '',
                position:           'support_worker',
                role:               'worker',
                department:         'care',
                shift:              'day',
                shift_start_time:   '09:00',
                shift_end_time:     '21:00',
                bypass_shift_check: false,
            },

            applyShiftTimes() {
                const t = this.shiftTimes[this.form.shift]
                if (!t) return
                this.form.shift_start_time = t.start
                this.form.shift_end_time   = t.end
            },

            applyEditShiftTimes() {
                const t = this.shiftTimes[this.editForm.shift]
                if (!t) return
                this.editForm.shift_start_time = t.start
                this.editForm.shift_end_time   = t.end
            },

            editForm: {
                name:               '',
                email:              '',
                position:           'support_worker',
                role:               'worker',
                department:         'care',
                shift:              'day',
                shift_start_time:   '09:00',
                shift_end_time:     '21:00',
                bypass_shift_check: false,
            },

            openEdit(id) {
                const s = this.staff.find(x => x.id === id)
                if (!s) return

                const shift = this.shiftTimes[s.shift] ? s.shift : 'day'
                const fallback = this.shiftTimes[shift]

                this.editUserId = id
                this.editForm = {
                    name:               s.name || '',
                    email:              s.email || '',
                    position:           s.position || 'support_worker',
                    role:               s.role || 'worker',
                    department:         s.department || 'care',
                    shift:              shift,
                    shift_start_time:   s.shift_start_time || fallback.start,
                    shift_end_time:     s.shift_end_time || fallback.end,
                    bypass_shift_check: !!s.bypass_shift_check,
                }
                this.submitting = false
                this.showEditModal = true
            },

            closeEdit() {
                this.showEditModal = false
                this.submitting = false
                this.editUserId = null
            },

            resetForm() {
                this.submitting = false
                this.form = {
                    name:               '',
                    email:              '',
                    position:           'support_worker',
                    role:               'worker',
                    department:         'care',
                    shift:              'day',
                    shift_start_time:   '09:00',
                    shift_end_time:     '21:00',
                    bypass_shift_check: false,
                }
            }
        }))
    })
</script>

@endsection