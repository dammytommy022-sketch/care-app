<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Resident;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function store(Request $request, Resident $resident)
    {
        $validated = $request->validate([
            'activity_type'     => 'required|string',
            'activity_time'     => 'required|date',
            'meal_type'         => 'nullable|string',
            'meal_intake'       => 'nullable|string',
            'bathing_type'      => 'nullable|string',
            'toileting_type'    => 'nullable|string',
            'medication_name'   => 'nullable|string',
            'medication_dosage' => 'nullable|string',
            'medication_route'  => 'nullable|string',
            'behavior_type'     => 'nullable|string',
            'mood'              => 'nullable|string',
            'assistance_level'  => 'nullable|string',
            'duration_minutes'  => 'nullable|integer|min:0',
            'notes'             => 'nullable|string',
            'staff_name'        => 'nullable|string',
        ]);
        //dd($validated);
        $resident->activities()->create($validated);

        return back()->with('success', 'Activity logged successfully');
    }

    public function destroy(Resident $resident, Activity $activity)
    {
        if ($activity->resident_id !== $resident->id) {
            abort(403, 'This activity does not belong to this resident.');
        }

        $activity->delete();

        return back()->with('success', 'Activity deleted successfully');
    }
}