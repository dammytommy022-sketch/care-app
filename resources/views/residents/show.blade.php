@extends('layouts.app')

@section('content')
<div x-data="carePlanManager" class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-50">

    @if(session('success'))
        <div 
            x-data="{ show: true }"
            x-show="show"
            class="mb-4 p-4 rounded-lg bg-green-50 border border-green-200 text-green-800 flex justify-between items-center"
            >
            <span>{{ session('success') }}</span>
            <button @click="show = false" class="text-green-600 hover:text-green-900">✕</button>
        </div>
    @endif

    <div class="max-w-7xl mx-auto px-4 py-8">

        {{-- HEADER --}}
        <div class="flex items-start gap-4 mb-8">

            {{-- Back Button --}}
            <a href="{{ route('residents.index') }}"
            class="h-9 w-9 flex items-center justify-center rounded-full 
                    hover:bg-slate-100 transition mt-1">
                <i data-lucide="arrow-left" class="h-5 w-5 text-slate-700"></i>
            </a>

            <div class="flex-1">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                    {{-- Avatar + Name Section --}}
                    <div class="flex items-center gap-4">

                        {{-- Avatar --}}
                        <div class="h-16 w-16 rounded-full ring-2 ring-slate-100 
                                    bg-gradient-to-br from-slate-100 to-slate-200 
                                    flex items-center justify-center 
                                    text-slate-600 text-xl font-medium">
                            {{ strtoupper(substr($resident->basic_info['first_name'],0,1)) }}
                            {{ strtoupper(substr($resident->basic_info['last_name'],0,1)) }}
                        </div>

                        {{-- Name & Meta --}}
                        <div>
                            <h1 class="text-2xl font-bold text-slate-900">
                                {{ $resident->basic_info['first_name'] }}
                                {{ $resident->basic_info['last_name'] }}
                            </h1>

                            <div class="flex items-center gap-3 mt-1 text-slate-500 text-sm">

                                @if(!empty($resident->basic_info['date_of_birth']))
                                    <span>
                                        {{ \Carbon\Carbon::parse($resident->basic_info['date_of_birth'])->age }} years old
                                    </span>
                                @endif

                                @if(!empty($resident->placement_info['room_number']))
                                    <span class="flex items-center gap-1">
                                        <i data-lucide="map-pin" class="h-3.5 w-3.5"></i>
                                        Room {{ $resident->placement_info['room_number'] }}
                                    </span>
                                @endif

                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex gap-2">
                        <button class="inline-flex items-center gap-2 px-4 py-2 
                                bg-white border border-slate-200 
                                rounded-lg text-sm font-medium
                                hover:bg-slate-50 hover:shadow-sm
                                transition">
                            <i data-lucide="file-text" class="h-4 w-4"></i>
                            Download PDF
                        </button>

                        <button
                            onclick="editResident({{ $resident->id }})"
                            class="inline-flex items-center gap-2 px-4 py-2 
                                border border-slate-200 
                                rounded-lg text-sm font-medium
                                hover:bg-slate-50 hover:shadow-sm
                                transition">
                            <i data-lucide="pencil" class="h-4 w-4"></i>
                            Edit Profile
                        </button>
                    </div>

                </div>
            </div>
        </div>

        {{-- TABS --}}
        <div class="mb-6 flex flex-wrap gap-2 bg-slate-100 p-1 rounded-lg w-fit">

            <button
                @click="tab='overview'"
                class="px-2 py-2 text-sm rounded-md transition"
                :class="tab === 'overview'
                    ? 'bg-white text-slate-900 font-semibold shadow'
                    : 'text-slate-600 hover:text-slate-900'"
            >
                Overview
            </button>

            <button
                @click="tab='careplans'"
                class="px-2 py-2 text-sm rounded-md transition"
                :class="tab === 'careplans'
                    ? 'bg-white text-slate-900 font-semibold shadow'
                    : 'text-slate-600 hover:text-slate-900'"
            >
                Care Plans
                <span class="ml-1 text-xs text-slate-500">
                    ({{ $carePlans->count() }})
                </span>
            </button>

            <button
                @click="tab='activities'"
                class="px-2 py-2 text-sm rounded-md transition"
                :class="tab === 'activities'
                    ? 'bg-white text-slate-900 font-semibold shadow'
                    : 'text-slate-600 hover:text-slate-900'"
            >
                Activities
                <span class="ml-1 text-xs text-slate-500">
                    ({{ $activities->count() }})
                </span>
            </button>

            <button
                @click="tab='logs'"
                class="px-2 py-2 text-sm rounded-md transition"
                :class="tab === 'logs'
                    ? 'bg-white text-slate-900 font-semibold shadow'
                    : 'text-slate-600 hover:text-slate-900'"
            >
                Hourly Checks
                <span class="ml-1 text-xs text-slate-500">
                    ({{ $careLogs->count() }})
                </span>
            </button>

        </div>

        {{-- OVERVIEW --}}
        <div x-show="tab === 'overview'" x-transition class="space-y-6">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- HEALTH --}}
                <div class="bg-white border border-slate-100 rounded-xl p-6 lg:col-span-2 shadow-sm">
                    <h2 class="text-lg font-semibold mb-4 flex items-center gap-2">
                        <i class="fas fa-heart text-rose-500"></i>
                        Health Information
                    </h2>

                    <div class="space-y-4">

                        @if(!empty($resident->medical_info['mobility_level']))
                            <div class="flex flex-wrap gap-2">
                                <span class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-full bg-blue-50 text-blue-700">
                                    <i class="fas fa-walking mr-1 text-xs"></i>
                                    {{ ucfirst(str_replace('_',' ',$resident->medical_info['mobility_level'])) }}
                                </span>
                            </div>
                        @endif

                        @php
                            $conditions = json_decode($resident->medical_info['medical_conditions'] ?? '[]', true);
                        @endphp
                        @if(!empty($conditions))
                            <div>
                                <h4 class="text-sm font-medium text-slate-700 mb-2">Medical Conditions</h4>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($conditions as $condition)
                                        <span class="px-3 py-1 text-xs bg-slate-50 border border-slate-200 rounded-full">
                                            {{ $condition }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @php
                            $allergies = json_decode($resident->medical_info['allergies'] ?? '[]', true);
                        @endphp
                        @if(!empty($allergies))
                            <div>
                                <h4 class="text-sm font-medium text-slate-700 mb-2 flex items-center gap-1">
                                    <i class="fas fa-exclamation-triangle text-amber-500"></i>
                                    Allergies
                                </h4>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($allergies as $allergy)
                                        <span class="px-3 py-1 text-xs bg-rose-50 text-rose-700 rounded-full">
                                            {{ $allergy }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if(!empty($resident->medical_info['dietary_requirements']))
                            <div>
                                <h4 class="text-sm font-medium text-slate-700 mb-2 flex items-center gap-1">
                                    <i class="fas fa-utensils text-orange-500"></i>
                                    Dietary Requirements
                                </h4>
                                <p class="text-slate-600 text-sm">{{ $resident->medical_info['dietary_requirements'] }}</p>
                            </div>
                        @endif

                        @if(!empty($resident->medical_info['notes']))
                            <div>
                                <h4 class="text-sm font-medium text-slate-700 mb-2">Notes</h4>
                                <p class="text-slate-600 text-sm">{{ $resident->medical_info['notes'] }}</p>
                            </div>
                        @endif

                    </div>
                </div>

                {{-- EMERGENCY --}}
                <div class="bg-white border border-slate-100 rounded-xl p-6 shadow-sm">
                    <h2 class="text-lg font-semibold mb-4 flex items-center gap-2">
                        <i class="fas fa-phone text-blue-500"></i>
                        Emergency Contact
                    </h2>

                    @if($resident->guardian_info['name'] ?? false)
                        <div class="space-y-3">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-user text-slate-400"></i>
                                <span class="font-medium">{{ $resident->guardian_info['name'] }}</span>
                            </div>

                            @if(!empty($resident->guardian_info['relationship']))
                                <p class="text-sm text-slate-500">{{ $resident->guardian_info['relationship'] }}</p>
                            @endif

                            @if(!empty($resident->guardian_info['phone']))
                                <a href="tel:{{ $resident->guardian_info['phone'] }}"
                                class="flex items-center gap-2 text-blue-600 hover:text-blue-700 transition">
                                    <i class="fas fa-phone text-sm"></i>
                                    {{ $resident->guardian_info['phone'] }}
                                </a>
                            @endif
                        </div>
                    @else
                        <p class="text-slate-500 text-sm">No emergency contact on file</p>
                    @endif

                    <div class="mt-6 pt-6 border-t border-slate-100">
                        <h4 class="text-sm font-medium text-slate-700 mb-2 flex items-center gap-1">
                            <i class="fas fa-calendar text-slate-400"></i>
                            Admission Date
                        </h4>
                        <p class="text-slate-600 text-sm">
                            {{ $resident->placement_info['admission_date'] 
                                ? \Carbon\Carbon::parse($resident->placement_info['admission_date'])->format('F j, Y')
                                : 'Not recorded' }}
                        </p>
                    </div>
                </div>

            </div>

            {{-- QUICK ACTIONS --}}
            <div class="flex flex-wrap gap-3">
                <button @click="openActivity = true"
                    class="inline-flex items-center px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-lg shadow transition hover:scale-105 active:scale-95">
                    <i class="fas fa-plus mr-2"></i>
                    Log Activity
                </button>

                <button @click="openCreate()"
                    class="inline-flex items-center px-4 py-2 border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium rounded-lg shadow-sm transition hover:scale-105 active:scale-95">
                    <i class="fas fa-plus mr-2"></i>
                    Add Care Plan
                </button>

                <button @click="openCareLog = true"
                    class="inline-flex items-center px-4 py-2 border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-medium rounded-lg shadow-sm transition hover:scale-105 active:scale-95">
                    <i class="fas fa-plus mr-2"></i>
                    Record Check
                </button>
            </div>

        </div>

        {{-- CARE PLANS --}}
        <div x-show="tab === 'careplans'" x-transition class="space-y-6">

            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-slate-900">Care Plans</h2>
                <button 
                    @click="openCreate()"
                    class="inline-flex items-center px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-lg shadow transition hover:scale-105 active:scale-95">
                    <i class="fas fa-plus mr-2 text-sm"></i>
                    Add Care Plan
                </button>
            </div>

            @if($carePlans->isEmpty())
                <div class="border border-slate-100 rounded-xl p-12 text-center bg-white shadow-sm">
                    <div class="flex justify-center mb-4">
                        <i class="fas fa-file-alt text-4xl text-slate-300"></i>
                    </div>
                    <h3 class="text-lg font-medium text-slate-900 mb-2">No care plans yet</h3>
                    <p class="text-slate-500 mb-4">Create the first care plan for this resident</p>
                    <button 
                        @click="openCreate()"
                        class="inline-flex items-center px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-lg shadow transition hover:scale-105 active:scale-95">
                        <i class="fas fa-plus mr-2 text-sm"></i>
                        Create Care Plan
                    </button>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($carePlans as $plan)
                        @include('residents.partials.card', ['plan' => $plan])
                    @endforeach
                </div>
            @endif

        </div>

        {{-- ACTIVITIES --}}
        <div x-show="tab === 'activities'" x-transition class="space-y-6">

            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-slate-900">Daily Care Activities</h2>
                <button 
                    @click="openActivity = true"
                    class="inline-flex items-center px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-lg shadow transition hover:scale-105 active:scale-95">
                    <i class="fas fa-plus mr-2 text-sm"></i>
                    Log Activity
                </button>
            </div>

            <div class="bg-white border border-slate-100 rounded-xl p-6 shadow-sm">
                @if($activities->isEmpty())
                    <div class="text-center py-12">
                        <i class="fas fa-clipboard-list text-4xl text-slate-300 mb-4"></i>
                        <h3 class="text-lg font-medium text-slate-900 mb-2">No activities logged</h3>
                        <p class="text-slate-500 mb-4">Start by logging the first care activity.</p>
                        <button 
                            @click="openActivity = true"
                            class="inline-flex items-center px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-lg shadow transition hover:scale-105 active:scale-95">
                            <i class="fas fa-plus mr-2 text-sm"></i>
                            Log Activity
                        </button>
                    </div>
                @else
                    <div class="space-y-6">
                        <div class="bg-white border border-slate-100 rounded-xl p-6 shadow-sm">
                            @include('residents.partials.activityTimeline')
                        </div>
                    </div>
                @endif
            </div>

        </div>

        {{-- HOURLY CHECKS --}}
        <div x-show="tab === 'logs'" x-transition class="space-y-6">

            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-slate-900">Hourly Checks</h2>
                <button 
                    @click="openCareLog = true"
                    class="inline-flex items-center px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-lg shadow transition hover:scale-105 active:scale-95">
                    <i class="fas fa-plus mr-2 text-sm"></i>
                    Record Check
                </button>
            </div>

            <div class="bg-white border border-slate-100 rounded-xl p-6 shadow-sm">

                @if($careLogs->isEmpty())
                    <div class="text-center py-12">
                        <i class="fas fa-clock text-4xl text-slate-300 mb-4"></i>
                        <h3 class="text-lg font-medium text-slate-900 mb-2">No hourly checks recorded</h3>
                        <p class="text-slate-500 mb-4">Start recording regular care checks for this resident.</p>
                        <button 
                            @click="openCareLog = true"
                            class="inline-flex items-center px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium rounded-lg shadow transition hover:scale-105 active:scale-95">
                            <i class="fas fa-plus mr-2 text-sm"></i>
                            Record Check
                        </button>
                    </div>
                @else
                    <div class="space-y-6">
                        <div class="bg-white border border-slate-100 rounded-xl p-6 shadow-sm">
                            @include('residents.partials.carelog-timeline')
                        </div>
                    </div>
                @endif

            </div>

        </div>

    </div>

    @include('residents.partials.care-plan-modal')
    @include('residents.partials.activity-modal')
    @include('residents.partials.carelog-modal')

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('carePlanManager', () => ({
            tab: 'overview',
            showModal: false,
            isEditing: false,
            currentPlanId: null,
            openActivity: false,
            openCareLog: false,

            form: {
                id: null,
                title: '',
                goal: '',
                category: 'personal_care',
                frequency: 'daily',
                priority: 'medium',
                status: 'active',
                start_date: '',
                review_date: '',
                notes: ''
            },

            interventions: [],
            newIntervention: '',

            resetForm() {
                this.form = {
                    id: null,
                    title: '',
                    goal: '',
                    category: 'personal_care',
                    frequency: 'daily',
                    priority: 'medium',
                    status: 'active',
                    start_date: '',
                    review_date: '',
                    notes: ''
                }
                this.interventions = []
            },

            openCreate() {
                this.isEditing = false
                this.currentPlanId = null
                this.resetForm()
                this.showModal = true
            },

            openEdit(planId) {
                const plan = @json($carePlans).find(p => p.id === planId)

                this.isEditing = true
                this.currentPlanId = planId
                this.form.id = planId

                this.form.title = plan?.plan_info?.title || ''
                this.form.goal = plan?.plan_info?.goal || ''
                this.form.category = plan?.plan_info?.category || 'personal_care'
                this.form.frequency = plan?.plan_info?.frequency || 'daily'
                this.form.priority = plan?.plan_info?.priority || 'medium'
                this.form.status = plan?.plan_info?.status || 'active'
                this.form.start_date = plan?.plan_info?.start_date || ''
                this.form.review_date = plan?.review_info?.review_date || ''
                this.form.notes = plan?.plan_info?.notes || ''
                this.interventions = plan?.plan_info?.interventions || []

                this.showModal = true
            },

            addIntervention() {
                if (this.newIntervention.trim() !== '') {
                    this.interventions.push(this.newIntervention)
                    this.newIntervention = ''
                }
            },

            removeIntervention(index) {
                this.interventions.splice(index, 1)
            }
        }))
    })
</script>

@endsection