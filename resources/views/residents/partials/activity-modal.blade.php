{{-- resources/views/residents/partials/activity-modal.blade.php --}}

<div
    x-show="openActivity"
    x-cloak
    x-transition
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm"
>
    <div
        @click.away="openActivity = false"
        x-data="activityForm()"
        class="bg-white w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-2xl shadow-xl p-6"
    >

        {{-- HEADER --}}
        <div class="mb-6">
            <h2 class="text-xl font-semibold text-slate-900">Log Activity</h2>
            <p class="text-sm text-slate-500 mt-1">Record a care activity for this resident</p>
        </div>

        {{-- FORM --}}
        <form
            method="POST"
            action="{{ route('residents.activities.store', $resident->id) }}"
            class="space-y-4"
            @submit="submitting = true"
        >
            @csrf
            <input type="hidden" name="resident_id" value="{{ $resident->id }}">

            {{-- ROW 1: Activity Type + Time --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div class="space-y-2">
                    <label class="block text-sm font-medium">Activity Type *</label>
                    <select
                        name="activity_type"
                        x-model="form.activity_type"
                        required
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                        <option value="meal">Meal</option>
                        <option value="bathing">Bathing</option>
                        <option value="toileting">Toileting</option>
                        <option value="medication">Medication</option>
                        <option value="behavior">Behavior Monitoring</option>
                        <option value="exercise">Exercise</option>
                        <option value="social">Social Activity</option>
                        <option value="sleep">Sleep</option>
                        <option value="hygiene">Hygiene</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium">Time *</label>
                    <input
                        type="datetime-local"
                        name="activity_time"
                        x-model="form.activity_time"
                        required
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                </div>

            </div>

            {{-- MEAL FIELDS --}}
            <div
                x-show="form.activity_type === 'meal'"
                x-transition
                class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 bg-orange-50 rounded-lg border border-orange-100"
            >
                <div class="space-y-2">
                    <label class="block text-sm font-medium">Meal Type</label>
                    <select
                        name="meal_type"
                        x-model="form.meal_type"
                        class="w-full border border-slate-200 bg-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                        <option value="">--Select Meal Type--</option>
                        <option value="breakfast">Breakfast</option>
                        <option value="lunch">Lunch</option>
                        <option value="dinner">Dinner</option>
                        <option value="snack">Snack</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium">Intake Amount</label>
                    <select
                        name="meal_intake"
                        x-model="form.meal_intake"
                        class="w-full border border-slate-200 bg-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                        <option value="">--Select Intake Amount--</option>
                        <option value="all">All (100%)</option>
                        <option value="most">Most (75%)</option>
                        <option value="half">Half (50%)</option>
                        <option value="little">Little (25%)</option>
                        <option value="none">None (0%)</option>
                    </select>
                </div>
            </div>

            {{-- BATHING FIELDS --}}
            <div
                x-show="form.activity_type === 'bathing'"
                x-transition
                class="p-4 bg-blue-50 rounded-lg border border-blue-100"
            >
                <div class="space-y-2">
                    <label class="block text-sm font-medium">Bathing Type</label>
                    <select
                        name="bathing_type"
                        x-model="form.bathing_type"
                        class="w-full border border-slate-200 bg-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                        <option value="">--Select Bathing Type--</option>

                        <option value="full_bath">Full Bath</option>
                        <option value="shower">Shower</option>
                        <option value="bed_bath">Bed Bath</option>
                        <option value="partial_wash">Partial Wash</option>
                    </select>
                </div>
            </div>

            {{-- TOILETING FIELDS --}}
            <div
                x-show="form.activity_type === 'toileting'"
                x-transition
                class="p-4 bg-green-50 rounded-lg border border-green-100"
            >
                <div class="space-y-2">
                    <label class="block text-sm font-medium">Assistance Level</label>
                    <select
                        name="toileting_type"
                        x-model="form.toileting_type"
                        class="w-full border border-slate-200 bg-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                        <option value="">--Select Toileting Type--</option>
                        <option value="independent">Independent</option>
                        <option value="assisted">Assisted</option>
                        <option value="incontinence">Incontinence</option>
                    </select>
                </div>
            </div>

            {{-- MEDICATION FIELDS --}}
            <div
                x-show="form.activity_type === 'medication'"
                x-transition
                class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 bg-purple-50 rounded-lg border border-purple-100"
            >
                <div class="space-y-2">
                    <label class="block text-sm font-medium">Medication Name *</label>
                    <input
                        type="text"
                        name="medication_name"
                        x-model="form.medication_name"
                        placeholder="e.g. Aspirin"
                        class="w-full border border-slate-200 bg-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium">Dosage</label>
                    <input
                        type="text"
                        name="medication_dosage"
                        x-model="form.medication_dosage"
                        placeholder="e.g. 100mg"
                        class="w-full border border-slate-200 bg-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium">Route</label>
                    <select
                        name="medication_route"
                        x-model="form.medication_route"
                        class="w-full border border-slate-200 bg-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                        <option value="">--Select Route--</option>
                        <option value="oral">Oral</option>
                        <option value="injection">Injection</option>
                        <option value="topical">Topical</option>
                        <option value="inhaled">Inhaled</option>
                        <option value="other">Other</option>
                    </select>
                </div>
            </div>

            {{-- BEHAVIOR FIELDS --}}
            <div
                x-show="form.activity_type === 'behavior'"
                x-transition
                class="p-4 bg-amber-50 rounded-lg border border-amber-100"
            >
                <div class="space-y-2">
                    <label class="block text-sm font-medium">Observed Behavior</label>
                    <select
                        name="behavior_type"
                        x-model="form.behavior_type"
                        class="w-full border border-slate-200 bg-white rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                        <option value="">--Select Behavior Type--</option>
                        <option value="calm">Calm</option>
                        <option value="agitated">Agitated</option>
                        <option value="confused">Confused</option>
                        <option value="aggressive">Aggressive</option>
                        <option value="withdrawn">Withdrawn</option>
                        <option value="cooperative">Cooperative</option>
                        <option value="anxious">Anxious</option>
                    </select>
                </div>
            </div>

            {{-- COMMON FIELDS: Mood + Assistance Level + Duration --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div class="space-y-2">
                    <label class="block text-sm font-medium">Mood</label>
                    <select
                        name="mood"
                        x-model="form.mood"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                        <option value="">--Select Mood--</option>
                        <option value="happy">😊 Happy</option>
                        <option value="content">🙂 Content</option>
                        <option value="neutral">😐 Neutral</option>
                        <option value="sad">😢 Sad</option>
                        <option value="anxious">😟 Anxious</option>
                        <option value="agitated">😠 Agitated</option>
                        <option value="confused">😕 Confused</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium">Assistance Level</label>
                    <select
                        name="assistance_level"
                        x-model="form.assistance_level"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                        <option value="">--Select Assistance Level--</option>
                        <option value="independent">Independent</option>
                        <option value="supervision">Supervision</option>
                        <option value="minimal_assist">Minimal Assist</option>
                        <option value="moderate_assist">Moderate Assist</option>
                        <option value="full_assist">Full Assist</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium">Duration (minutes)</label>
                    <input
                        type="number"
                        name="duration_minutes"
                        x-model="form.duration_minutes"
                        placeholder="Optional"
                        min="0"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    >
                </div>

            </div>

            {{-- NOTES --}}
            <div class="space-y-2">
                <label class="block text-sm font-medium">Notes</label>
                <textarea
                    name="notes"
                    x-model="form.notes"
                    rows="3"
                    placeholder="Additional details about the activity..."
                    class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300 min-h-[80px]"
                ></textarea>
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
                    @click="openActivity = false; resetForm()"
                    class="px-4 py-2 border border-slate-200 rounded-lg hover:bg-slate-50 transition text-sm font-medium"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    :disabled="submitting"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-lg transition text-sm font-medium disabled:opacity-60"
                >
                    {{-- Spinner (mirrors React's Loader2 animate-spin) --}}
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
                    Log Activity
                </button>
            </div>

        </form>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('activityForm', () => ({
            submitting: false,

            form: {
                activity_type:     '',
                activity_time:     new Date().toISOString().slice(0, 16),
                meal_type:         '',
                meal_intake:       '',
                bathing_type:      '',
                toileting_type:    '',
                medication_name:   '',
                medication_dosage: '',
                medication_route:  '',
                behavior_type:     '',
                mood:              '',
                assistance_level:  '',
                duration_minutes:  '',
                notes:             '',
                staff_name:        '',
            },

            resetForm() {
                this.submitting = false
                this.form = {
                    activity_type:     '',
                    activity_time:     new Date().toISOString().slice(0, 16),
                    meal_type:         '',
                    meal_intake:       '',
                    bathing_type:      '',
                    toileting_type:    '',
                    medication_name:   '',
                    medication_dosage: '',
                    medication_route:  '',
                    behavior_type:     '',
                    mood:              '',
                    assistance_level:  '',
                    duration_minutes:  '',
                    notes:             '',
                    staff_name:        '',
                }
            }
        }))
    })
</script>