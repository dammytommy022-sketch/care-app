<div 
    x-show="showModal"
    x-cloak
    x-transition
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm"
    >

    <div 
        @click.away="showModal = false"
        class="bg-white w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-2xl shadow-xl p-6"
        >

        {{-- HEADER --}}
        <div class="mb-6">
            <h2 class="text-xl font-semibold text-slate-900"
                x-text="isEditing ? 'Edit Care Plan' : 'Create Care Plan'">
            </h2>

            <p class="text-sm text-slate-500 mt-1"
                x-text="isEditing 
                    ? 'Update the care plan details'
                    : 'Add a new care plan for this resident'">
            </p>
        </div>

        {{-- FORM --}}
        <form 
            method="POST"
            :action="isEditing 
                ? `/residents/{{ $resident->id }}/careplans/${form.id}` 
                : `/residents/{{ $resident->id }}/careplans`"
            class="space-y-6"
            >
            @csrf

            <template x-if="isEditing">
                <input type="hidden" name="_method" value="PUT">
            </template>

            <input type="hidden" name="resident_id" value="{{ $resident->id }}">

            {{-- TITLE --}}
            <div>
                <label class="block text-sm font-medium mb-1">Plan Title *</label>
                <input type="text"
                    name="title"
                    x-model="form.title"
                    required
                    class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300">
            </div>

            {{-- GOAL --}}
            <div>
                <label class="block text-sm font-medium mb-1">Goal *</label>
                <textarea name="goal"
                    x-model="form.goal"
                    rows="3"
                    required
                    class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"></textarea>
            </div>

            {{-- CATEGORY --}}
            <div>
                <label class="block text-sm font-medium mb-1">Category *</label>
                <select name="category"
                        x-model="form.category"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300">
                    <option value="personal_care">Personal Care</option>
                    <option value="nutrition">Nutrition</option>
                    <option value="mobility">Mobility</option>
                    <option value="medication">Medication</option>
                    <option value="social">Social</option>
                    <option value="mental_health">Mental Health</option>
                    <option value="sleep">Sleep</option>
                    <option value="communication">Communication</option>
                    <option value="other">Other</option>
                </select>
            </div>

            {{-- FREQUENCY --}}
            <div>
                <label class="block text-sm font-medium mb-1">Frequency</label>
                <select name="frequency"
                        x-model="form.frequency"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300">
                    <option value="daily">Daily</option>
                    <option value="weekly">Weekly</option>
                    <option value="monthly">Monthly</option>
                    <option value="as_needed">As Needed</option>
                </select>
            </div>

            {{-- PRIORITY --}}
            <div>
                <label class="block text-sm font-medium mb-1">Priority</label>
                <select name="priority"
                        x-model="form.priority"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300">
                    <option value="low">Low</option>
                    <option value="medium">Medium</option>
                    <option value="high">High</option>
                    <option value="critical">Critical</option>
                </select>
            </div>

            {{-- STATUS --}}
            <div>
                <label class="block text-sm font-medium mb-1">Status</label>
                <select name="status"
                        x-model="form.status"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300">
                    <option value="active">Active</option>
                    <option value="under_review">Under Review</option>
                    <option value="completed">Completed</option>
                    <option value="discontinued">Discontinued</option>
                </select>
            </div>

            {{-- DATES --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Start Date</label>
                    <input type="date"
                        name="start_date"
                        x-model="form.start_date"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Review Date</label>
                    <input type="date"
                        name="review_date"
                        x-model="form.review_date"
                        class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300">
                </div>
            </div>

            {{-- INTERVENTIONS --}}
            <div>
                <label class="block text-sm font-medium mb-1">Interventions</label>

                <div class="flex gap-2 mb-2">
                    <input type="text"
                        x-model="newIntervention"
                        @keydown.enter.prevent="addIntervention()"
                        placeholder="Type an intervention and press +"
                        class="flex-1 border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300">

                    <button type="button"
                        @click="addIntervention()"
                        class="px-4 border border-slate-200 rounded-lg hover:bg-slate-50 transition">
                        +
                    </button>
                </div>

                <div class="space-y-1">
                    <template x-for="(item, index) in interventions" :key="index">
                        <div class="flex items-center justify-between p-2 bg-slate-50 rounded-lg">
                            <span x-text="item" class="text-sm text-slate-700"></span>
                            <button type="button"
                                    @click="removeIntervention(index)"
                                    class="text-red-500 hover:text-red-700 transition ml-2">
                                ✕
                            </button>
                            <input type="hidden" name="interventions[]" :value="item">
                        </div>
                    </template>
                </div>
            </div>

            {{-- NOTES --}}
            <div>
                <label class="block text-sm font-medium mb-1">Notes</label>
                <textarea name="notes"
                    x-model="form.notes"
                    rows="2"
                    class="w-full border border-slate-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-slate-300"
                    placeholder="Any additional notes..."></textarea>
            </div>

            {{-- FOOTER --}}
            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="button"
                        @click="showModal = false; resetForm()"
                        class="px-4 py-2 border border-slate-200 rounded-lg hover:bg-slate-50 transition text-sm font-medium">
                    Cancel
                </button>

                <button type="submit"
                        class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-lg transition text-sm font-medium">
                    <span x-text="isEditing ? 'Update Care Plan' : 'Create Care Plan'"></span>
                </button>
            </div>

        </form>

    </div>
</div>