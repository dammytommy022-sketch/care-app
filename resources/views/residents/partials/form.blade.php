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
        <section class="space-y-4 pt-3">
            <h3 class="font-semibold text-slate-700">Placement</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input name="placement_info[room_number]" placeholder="Room Number" class="input">
                <input type="date" name="placement_info[admission_date]" class="input">
            </div>
            
        </section>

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