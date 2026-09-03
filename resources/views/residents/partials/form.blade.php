 {{-- PERSONAL INFO --}}
        <section class="space-y-4">
            <h3 class="font-semibold text-slate-700 pt-3">Personal Information</h3>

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
        @php
            $buildings = \App\Models\Building::orderBy('name')->get(['id', 'name', 'code', 'capacity']);

            // building_id => list of room numbers already taken by a resident
            $occupiedRooms = \App\Models\Resident::whereNotNull('building_id')
                ->get(['building_id', 'placement_info'])
                ->groupBy('building_id')
                ->map(fn ($group) => $group
                    ->pluck('placement_info.room_number')
                    ->filter(fn ($r) => $r !== null && $r !== '')
                    ->map(fn ($r) => (string) $r)
                    ->unique()
                    ->values()
                );
        @endphp
        <section class="space-y-4 pt-3">
            <h3 class="font-semibold text-slate-700">Placement</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="text-sm">Building</label>
                    <select name="building_id" id="placementBuilding" class="input"
                        data-buildings="{{ json_encode($buildings) }}"
                        data-occupied-rooms="{{ json_encode($occupiedRooms) }}"
                        onchange="renderRoomOptions(this.value)">
                        <option value="">Select building</option>
                        @foreach($buildings as $b)
                            <option value="{{ $b->id }}">{{ $b->name }} ({{ $b->code }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="text-sm">Room</label>
                    <select name="placement_info[room_number]" id="placementRoom" class="input">
                        <option value="">Select building first</option>
                    </select>
                </div>

                <div>
                    <label class="text-sm">Admission Date</label>
                    <input type="date" name="placement_info[admission_date]" class="input">
                </div>
            </div>

        </section>

        <script>
            function renderRoomOptions(buildingId, selectedRoom = '') {
                const buildingSelect = document.getElementById('placementBuilding');
                const roomSelect     = document.getElementById('placementRoom');
                if (!buildingSelect || !roomSelect) return;

                let buildings = [];
                let occupied  = {};
                try { buildings = JSON.parse(buildingSelect.dataset.buildings || '[]'); } catch (e) {}
                try { occupied  = JSON.parse(buildingSelect.dataset.occupiedRooms || '{}'); } catch (e) {}

                const building = buildings.find(b => String(b.id) === String(buildingId));
                roomSelect.innerHTML = '';

                if (!building) {
                    roomSelect.innerHTML = '<option value="">Select building first</option>';
                    return;
                }

                const capacity   = parseInt(building.capacity, 10) || 0;
                const takenRooms  = (occupied[String(buildingId)] || []).map(String);
                const selected    = (selectedRoom !== null && selectedRoom !== undefined) ? String(selectedRoom) : '';

                const placeholder = document.createElement('option');
                placeholder.value = '';
                placeholder.textContent = capacity ? 'Select room' : 'No rooms configured';
                roomSelect.appendChild(placeholder);

                let available = 0;
                for (let i = 1; i <= capacity; i++) {
                    const room = String(i);

                    // Skip rooms already taken by another resident, but keep the one
                    // currently assigned to the resident being edited.
                    if (takenRooms.includes(room) && room !== selected) continue;

                    const opt = document.createElement('option');
                    opt.value = room;
                    opt.textContent = 'Room ' + room;
                    if (room === selected) opt.selected = true;
                    roomSelect.appendChild(opt);
                    available++;
                }

                // Keep an out-of-range / legacy room value selectable when editing
                if (selected && !roomSelect.value) {
                    const opt = document.createElement('option');
                    opt.value = selected;
                    opt.textContent = 'Room ' + selected + ' (current)';
                    opt.selected = true;
                    roomSelect.appendChild(opt);
                }

                if (capacity && available === 0 && !selected) {
                    placeholder.textContent = 'No rooms available';
                }
            }
        </script>

        {{-- EMERGENCY CONTACT --}}
        <section class="space-y-4 pt-3">
            <h3 class="font-semibold text-slate-700">Emergency Contact</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">                
                <input name="guardian_info[name]" placeholder="Guardian Name" class="input">
                <input name="guardian_info[phone]" placeholder="Guardian Phone" class="input">
                <input name="guardian_info[relationship]" placeholder="Guardian Relationship" class="input">
            </div>
        </section>

        {{-- MEDICAL INFO --}}
        <section class="space-y-4 pt-3">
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
                <input type="hidden" id="conditionHiddenInput" name="medical_info[medical_conditions]">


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
                <input type="hidden" id="allergyHiddenInput" name="medical_info[allergies]">


            </div>


            <textarea name="medical_info[dietary_requirements]" placeholder="Dietary requirements" class="input h-20"></textarea>
            <textarea name="medical_info[notes]" placeholder="Additional notes" class="input h-24"></textarea>
            
        </section>