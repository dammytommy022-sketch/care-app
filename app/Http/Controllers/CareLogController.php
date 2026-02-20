<?php

namespace App\Http\Controllers;

use App\Models\CareLog;
use App\Models\Resident;
use Illuminate\Http\Request;

class CareLogController extends Controller
{
    public function store(Request $request, Resident $resident)
    {
        $validated = $request->validate([
            'check_type'        => 'required|string',
            'check_time'        => 'required|date',
            'location'          => 'nullable|string',
            'condition'         => 'nullable|string',
            'mood'              => 'nullable|string',
            'observations'      => 'required|string',
            'action_taken'      => 'nullable|string',
            'requires_followup' => 'boolean',
            'staff_name'        => 'nullable|string',
        ]);

        $resident->careLogs()->create([
            'created_by' => auth()->id(),
            'log_info'   => [
                'check_type'        => $validated['check_type'],
                'check_time'        => $validated['check_time'],
                'condition'         => $validated['condition'] ?? null,
                'mood'              => $validated['mood'] ?? null,
                'observations'      => $validated['observations'],
                'action_taken'      => $validated['action_taken'] ?? null,
                'requires_followup' => $validated['requires_followup'] ?? false,
            ],
            'meta_info'  => [
                'location'   => $validated['location'] ?? null,
                'staff_name' => $validated['staff_name'] ?? null,
            ],
        ]);

        return back()->with('success', 'Care check recorded successfully');
    }

    public function destroy(Resident $resident, CareLog $carelog)
    {
        if ($carelog->resident_id !== $resident->id) abort(403);
        $carelog->delete();
        return back()->with('success', 'Care log deleted successfully');
    }
}