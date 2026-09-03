<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Resident;
use App\Models\Building;
use App\Models\StaffAssignment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BuildingController extends Controller
{
   public function index()
    {
        $buildings   = Building::all();
        $residents   = Resident::all();
        $assignments = StaffAssignment::with('staff')->get();
        $users       = User::all();

        return view('buildings.index', compact('buildings', 'residents', 'assignments', 'users'));
    }

    public function store(Request $request)
    {
        
        $validated = $request->validate([
            'name' => 'required|string', 'code' => 'required|string|max:5|unique:buildings,code',
            'description' => 'nullable|string', 'capacity' => 'nullable|integer|min:1',
            'address' => 'nullable|string', 'notes' => 'nullable|string',
        ]);
        Building::create($validated);
        return back()->with('success', 'Building created successfully');
    }

    public function update(Request $request, Building $building)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'code' => ['required', 'string', 'max:5', Rule::unique('buildings', 'code')->ignore($building->id)],
            'description' => 'nullable|string', 'capacity' => 'nullable|integer|min:1',
            'address' => 'nullable|string', 'notes' => 'nullable|string',
        ]);
        $building->update($validated);
        return back()->with('success', 'Building updated successfully');
    }

    public function destroy(Building $building)
    {
        $building->assignments()->delete();
        $building->delete();
        return back()->with('success', 'Building deleted');
    }

    public function assignStaff(Request $request, Building $building)
    {
        $validated = $request->validate([
            'user_id'          => 'required|exists:users,id',
            'role_in_building' => 'nullable|string',
            'shift'            => 'required|in:day,night',
            'shift_start_time' => 'nullable|date_format:H:i',
            'shift_end_time'   => 'nullable|date_format:H:i',
        ]);

        StaffAssignment::updateOrCreate(
            [
                'building_id' => $building->id,
                'user_id'     => $validated['user_id'],
            ],
            [
                'role_in_building' => $validated['role_in_building'] ?? null,
                'is_active'        => true,
                'shift_info'       => [
                    'shift'      => $validated['shift'],
                    'start_time' => $validated['shift_start_time'] ?? null,
                    'end_time'   => $validated['shift_end_time'] ?? null,
                ],
            ]
        );

        return back()->with('success', 'Staff assigned successfully');
    }

    public function removeStaff(Building $building, StaffAssignment $assignment)
    {
        if ((int) $assignment->building_id !== $building->id) {
            return back()->with('error', 'That staff assignment does not belong to this building');
        }

        $assignment->delete();
        return back()->with('success', 'Staff removed from building');
    }

    public function assignResident(Building $building, Resident $resident)
    {
        if ((int) $resident->building_id === $building->id) {
            return back()->with('success', 'Resident is already assigned to this building');
        }

        if ($building->isAtCapacity()) {
            return back()->with('error', 'This building is at full capacity');
        }

        $resident->update(['building_id' => $building->id]);
        return back()->with('success', 'Resident assigned to building');
    }

    public function removeResident(Building $building, Resident $resident)
    {
        if ((int) $resident->building_id !== $building->id) {
            return back()->with('error', 'Resident is not assigned to this building');
        }

        $resident->update(['building_id' => null]);
        return back()->with('success', 'Resident removed from building');
    }
}