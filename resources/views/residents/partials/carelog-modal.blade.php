{{-- resources/views/residents/partials/carelog-modal.blade.php --}}

<div
    x-show="openCareLog"
    x-cloak
    x-transition
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm"
>
    <div
        @click.away="openCareLog = false"
        x-data="careLogForm()"
        class="bg-white w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-2xl shadow-xl p-6"
    >

        {{-- HEADER --}}
        <div class="mb-6">
            <h2 class="text-xl font-semibold text-slate-900">Record Check</h2>
            <p class="text-sm text-slate-500 mt-1">Log an hourly care check for this resident</p>
        </div>

        {{-- FORM --}}
        <form
            method="POST"
            action="{{ route('residents.carelogs.store', $resident->id) }}"
            class="space-y-4"
            @submit="submitting = true"
        >
            @csrf
            <input type="hidden" name="resident_id" value="{{ $resident->id }}">

            {{-- ROW 1: Check Type + Check Time --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div class="space-y-2">
                    <label class="block text-sm font-medium">Check Type</label>
                    <select
                        name="check_type"
                        x-model="form.check_type"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                        <option value="routine">Routine Check</option>
                        <option value="welfare">Welfare Check</option>
                        <option value="safety">Safety Check</option>
                        <option value="medical">Medical Check</option>
                        <option value="behavioral">Behavioral Check</option>
                        <option value="comfort">Comfort Check</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium">Check Time</label>
                    <input
                        type="datetime-local"
                        name="check_time"
                        x-model="form.check_time"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                </div>

            </div>

            {{-- ROW 2: Location + Condition --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div class="space-y-2">
                    <label class="block text-sm font-medium">Location</label>
                    <input
                        type="text"
                        name="location"
                        x-model="form.location"
                        placeholder="e.g. Room, Lounge"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium">Condition</label>
                    <select
                        name="condition"
                        x-model="form.condition"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                        <option value="sleeping">Sleeping</option>
                        <option value="awake_calm">Awake & Calm</option>
                        <option value="awake_alert">Awake & Alert</option>
                        <option value="distressed">Distressed</option>
                        <option value="requires_attention">Requires Attention</option>
                    </select>
                </div>

            </div>

            {{-- MOOD --}}
            <div class="space-y-2">
                <label class="block text-sm font-medium">Mood</label>
                <select
                    name="mood"
                    x-model="form.mood"
                    class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                >
                    <option value="happy">😊 Happy</option>
                    <option value="content">🙂 Content</option>
                    <option value="neutral">😐 Neutral</option>
                    <option value="anxious">😟 Anxious</option>
                    <option value="sad">😢 Sad</option>
                    <option value="agitated">😠 Agitated</option>
                </select>
            </div>

            {{-- OBSERVATIONS --}}
            <div class="space-y-2">
                <label class="block text-sm font-medium">Observations *</label>
                <textarea
                    name="observations"
                    x-model="form.observations"
                    rows="3"
                    required
                    placeholder="Detailed observations during check..."
                    class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300 min-h-[80px]"
                ></textarea>
            </div>

            {{-- ACTION TAKEN --}}
            <div class="space-y-2">
                <label class="block text-sm font-medium">Action Taken</label>
                <textarea
                    name="action_taken"
                    x-model="form.action_taken"
                    rows="2"
                    placeholder="Any actions or interventions..."
                    class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300 min-h-[60px]"
                ></textarea>
            </div>

            {{-- REQUIRES FOLLOW-UP --}}
            <div class="flex items-center gap-2">
                <input
                    type="hidden"
                    name="requires_followup"
                    value="0"
                >
                <input
                    type="checkbox"
                    id="requires_followup"
                    name="requires_followup"
                    value="1"
                    x-model="form.requires_followup"
                    class="h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-300"
                >
                <label for="requires_followup" class="text-sm cursor-pointer">
                    Requires follow-up
                </label>
            </div>

            {{-- STAFF NAME --}}
            <div class="space-y-2">
                <label class="block text-sm font-medium">Staff Name</label>
                <input
                    type="text"
                    name="staff_name"
                    x-model="form.staff_name"
                    placeholder="Your name"
                    class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                >
            </div>

            {{-- FOOTER --}}
            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <button
                    type="button"
                    @click="openCareLog = false; resetForm()"
                    class="px-4 py-2 border border-slate-200 rounded-lg hover:bg-slate-50 transition text-sm font-medium"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    :disabled="submitting"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-lg transition text-sm font-medium disabled:opacity-60"
                >
                    <svg
                        x-show="submitting"
                        class="animate-spin h-4 w-4"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                    >
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                    </svg>
                    Record Check
                </button>
            </div>

        </form>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('careLogForm', () => ({
            submitting: false,

            form: {
                check_type:        'routine',
                check_time:        new Date().toISOString().slice(0, 16),
                location:          '',
                condition:         'awake_calm',
                mood:              'content',
                observations:      '',
                action_taken:      '',
                requires_followup: false,
                staff_name:        '',
            },

            resetForm() {
                this.submitting = false
                this.form = {
                    check_type:        'routine',
                    check_time:        new Date().toISOString().slice(0, 16),
                    location:          '',
                    condition:         'awake_calm',
                    mood:              'content',
                    observations:      '',
                    action_taken:      '',
                    requires_followup: false,
                    staff_name:        '',
                }
            }
        }))
    })
</script>