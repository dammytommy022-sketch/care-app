<div id="residentModal"
     class="fixed inset-0 bg-black/40 hidden flex items-center justify-center z-50">

    <div class="bg-white w-full max-w-2xl rounded-lg p-6 overflow-y-auto max-h-[90vh]">
        <div class="flex justify-between items-center border-b pb-3">
            <h2 id="modalTitle" class="text-xl font-semibold mb-4">
                Add Resident
            </h2>
            <button type="button" onclick="closeResidentModal()" class="text-slate-500 hover:text-slate-700" >
                ✕ 
            </button>
        </div>

        <form id="residentForm" method="POST">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            @include('residents.partials.form')

            <div class="flex justify-end gap-3 mt-6">
                <button type="button" onclick="closeResidentModal()"
                    class="px-4 py-2 border rounded">
                    Cancel
                </button>

                <button class="px-4 py-2 bg-slate-900 text-white rounded">
                    Save
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openResidentModal() {
        document.getElementById('residentForm').action = "/residents";
        document.getElementById('formMethod').value = "POST";
        document.getElementById('modalTitle').innerText = "Add Resident";

        const buildingSelect = document.getElementById('placementBuilding');
        if (buildingSelect) {
            buildingSelect.value = '';
            renderRoomOptions('');
        }

        document.getElementById('residentModal').classList.remove('hidden');
    }

    function editResident(id) {
        fetch(`/residents/${id}/edit`)
            .then(res => res.json())
            .then(data => {
                fillResidentForm(data);
                document.getElementById('residentForm').action = `/residents/${id}`;
                document.getElementById('formMethod').value = "PUT";
                document.getElementById('modalTitle').innerText = "Edit Resident";
                document.getElementById('residentModal').classList.remove('hidden');
            });
    }

    function closeResidentModal() {
        document.getElementById('residentModal').classList.add('hidden');
    }
</script>
<script>
    
    let conditionTags = [];
    let allergyTags = [];

    function forceArray(value) {
        if (Array.isArray(value)) return value;

        if (typeof value === 'string') {
            try {
                const parsed = JSON.parse(value);
                return Array.isArray(parsed) ? parsed : [];
            } catch {
                return [];
            }
        }

        return [];
    }


    function addTag(type) {
        const input = document.getElementById(type + 'Input');
        const value = input.value.trim();
        if (!value) return;

        if (type === 'condition') {
            conditionTags = forceArray(conditionTags);
            conditionTags.push(value);
            renderTags('condition', conditionTags);
        }

        if (type === 'allergy') {
            allergyTags = forceArray(allergyTags);
            allergyTags.push(value);
            renderTags('allergy', allergyTags);
        }

        input.value = '';
    }


    function removeTag(type, index) {
        if (type === 'condition') conditionTags.splice(index, 1);
        if (type === 'allergy') allergyTags.splice(index, 1);

        renderTags(type, type === 'condition' ? conditionTags : allergyTags);
    }

    function syncHiddenInput(type, items) {
        const hiddenInput = document.getElementById(type + 'HiddenInput');
        hiddenInput.value = JSON.stringify(items);
    }

    function renderTags(type, items) {
        // ✅ Force array
        if (!Array.isArray(items)) {
            try {
                items = JSON.parse(items);
            } catch {
                items = [];
            }
        }

        const list = document.getElementById(type + 'List');
        if (!list) return;

        list.innerHTML = '';

        items.forEach((item, index) => {
            const tag = document.createElement('span');
            tag.className =
                'inline-flex items-center gap-1 px-2 py-1 text-xs bg-gray-100 rounded';

            tag.innerHTML = `
                ${item}
                <button type="button"
                    onclick="removeTag('${type}', ${index})"
                    class="text-red-500 text-xs ml-1">
                    ✕
                </button>
            `;

            list.appendChild(tag);
        });

        syncHiddenInput(type, items);
    }


    function fillResidentForm(data) {
        conditionTags = forceArray(data.medical_conditions);
        allergyTags = forceArray(data.allergies);

        renderTags('condition', conditionTags);
        renderTags('allergy', allergyTags);


        // BASIC INFO
        document.querySelector('[name="basic_info[first_name]"]').value = data.basic_info.first_name ?? '';
        document.querySelector('[name="basic_info[last_name]"]').value = data.basic_info.last_name ?? '';
        document.querySelector('[name="basic_info[date_of_birth]"]').value = data.basic_info.date_of_birth ?? '';
        document.querySelector('[name="basic_info[status]"]').value = data.basic_info.status ?? '';

        // PLACEMENT
        const buildingSelect = document.querySelector('[name="building_id"]');
        if (buildingSelect) buildingSelect.value = data.building_id ?? '';
        renderRoomOptions(data.building_id ?? '', data.placement_info.room_number ?? '');
        document.querySelector('[name="placement_info[admission_date]"]').value = data.placement_info.admission_date ?? '';

        // GUARDIAN
        document.querySelector('[name="guardian_info[name]"]').value = data.guardian_info.name ?? '';
        document.querySelector('[name="guardian_info[phone]"]').value = data.guardian_info.phone ?? '';
        document.querySelector('[name="guardian_info[relationship]"]').value = data.guardian_info.relationship ?? '';

        // MEDICAL
        document.querySelector('[name="medical_info[mobility_level]"]').value = data.medical_info.mobility_level ?? '';
        document.querySelector('[name="medical_info[dietary_requirements]"]').value = data.medical_info.dietary_requirements ?? '';
        document.querySelector('[name="medical_info[notes]"]').value = data.medical_info.notes ?? '';
    }

</script>



