<div id="addResidentModal" 
class="hidden fixed inset-0 z-50 bg-black/40 flex items-center justify-center p-4 overflow-y-auto">

    
    <form 
    method="POST"
    action="{{ route('residents.store') }}"
    class="bg-white w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-xl shadow-xl p-6 space-y-6">

        @csrf

        {{-- HEADER --}}
        <div class="flex justify-between items-center border-b pb-3">
            <h2 class="text-xl font-semibold">Add Resident</h2>
            <button
                type="button"
                onclick="closeResidentModal()"
                class="text-slate-500 hover:text-slate-700"
            >
                ✕ close
            </button>
        </div>

        {{-- PERSONAL INFO --}}
        <section class="space-y-4">
            <h3 class="font-semibold text-slate-700">Personal Information</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-sm">First Name *</label>
                    <input name="basic_info[first_name]" required class="input" />
                </div>

                <div>
                    <label class="text-sm">Last Name *</label>
                    <input name="basic_info[last_name]" required class="input" />
                </div>

                <div>
                    <label class="text-sm">Date of Birth</label>
                    <input type="date" name="basic_info[date_of_birth]" class="input" />
                </div>

                <div>
                    <label class="text-sm">Status</label>
                    <select name="basic_info[status]" class="input">
                        <option value="active">Active</option>
                        <option value="hospital">In Hospital</option>
                        <option value="discharged">Discharged</option>
                        <option value="deceased">Deceased</option>
                    </select>
                </div>
            </div>
        </section>

        {{-- PLACEMENT --}}
        <section class="space-y-4">
            <h3 class="font-semibold text-slate-700 pt-5">Placement</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input name="placement_info[room_number]" placeholder="Room Number" class="input">
                <input type="date" name="placement_info[admission_date]" class="input">
            </div>
            
        </section>

        {{-- EMERGENCY CONTACT --}}
        <section class="space-y-4">
            <h3 class="font-semibold text-slate-700">Emergency Contact</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">                
                <input name="guardian_info[name]" placeholder="Guardian Name" class="input">
                <input name="guardian_info[phone]" placeholder="Guardian Phone" class="input">
                <input name="guardian_info[relationship]" placeholder="Guardian Relationship" class="input">
            </div>
        </section>

        {{-- MEDICAL INFO --}}
        <section class="space-y-4">
            <h3 class="font-semibold text-slate-700">Medical Information</h3>

            {{-- MOBILITY --}}
            <select name="medical_info[mobility_level]" class="input w-full">
                <option value="independent">Independent</option>
                <option value="needs_assistance">Needs Assistance</option>
                <option value="wheelchair">Wheelchair</option>
            </select>

            {{-- MEDICAL CONDITIONS --}}
            <div>
                <label class="text-sm font-medium">Medical Conditions</label>

                <div class="flex gap-2">
                    <input id="conditionInput" class="input flex-1">
                    <button type="button" onclick="addTag('condition')" class="px-3 py-2 border rounded">
                        +
                    </button>
                </div>

                <div id="conditionList" class="flex flex-wrap gap-2 mt-2"></div>
            </div>

            {{-- ALLERGIES --}}
            <div>
                <label class="text-sm font-medium">Allergies</label>

                <div class="flex gap-2">
                    <input id="allergyInput" class="input flex-1">
                    <button type="button" onclick="addTag('allergy')" class="px-3 py-2 border rounded">
                        +
                    </button>
                </div>

                <div id="allergyList" class="flex flex-wrap gap-2 mt-2"></div>
            </div>


            <textarea name="medical_info[notes]" placeholder="Dietary requirements" class="input h-20"></textarea>
            <textarea name="medical_info[dietary_requirements]" placeholder="Additional notes" class="input h-24"></textarea>
            
        </section>

        {{-- ACTIONS --}}
        <div class="flex justify-end gap-3 border-t pt-4">
            <button
                type="button"
                onclick="closeResidentModal()"
                class="px-4 py-2 border rounded"
            >
                Cancel
            </button>

            <button
                type="submit"
                class="px-4 py-2 bg-slate-900 text-white rounded"
            >
                Add Resident
            </button>
        </div>
    </form>
</div>

<script>
    function closeResidentModal() {
        document.getElementById('addResidentModal').classList.add('hidden')
    }
    
    function addTag(type) {
        const input = document.getElementById(type + 'Input');
        const list = document.getElementById(type + 'List');
        const value = input.value.trim();

        if (!value) return;

        const key =
            type === 'condition'
                ? 'medical_conditions'
                : 'allergies';

        const tag = document.createElement('div');
        tag.className = "flex items-center gap-1 bg-slate-100 px-2 py-1 rounded text-sm";

        tag.innerHTML = `
            <span>${value}</span>
            <button type="button" onclick="this.parentElement.remove()">✕</button>
            <input type="hidden"
                name="medical_info[${key}][]"
                value="${value}">
        `;

        list.appendChild(tag);
        input.value = '';
    }
</script>


