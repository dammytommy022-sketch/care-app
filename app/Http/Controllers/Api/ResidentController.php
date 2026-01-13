<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Resident;
use Illuminate\Http\Request;
use Carbon\Carbon;


class ResidentController extends Controller
{
    public function index()
    {
        return response()->json(
            Resident::get([
                'id',
                'basic_info',
                'placement_info',
                'medical_info',
                'created_at'
            ])
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'basic_info' => 'required|array',
            'placement_info' => 'nullable|array',
            'guardian_info' => 'nullable|array',
            'medical_info' => 'nullable|array',
        ]);

        $resident_id = "RHCA" . str_pad(3, "0", STR_PAD_LEFT);

        $resident = Resident::create([
            'resident_id' => $resident_id,
            'basic_info' => $validated['basic_info'],
            'placement_info' => $validated['placement_info'] ?? null,
            'guardian_info' => $validated['guardian_info'] ?? null,
            'medical_info' => $validated['medical_info'] ?? null,
            'created_by' => auth()->id(),
        ]);

        // ✅ Generate resident_id AFTER creation
        $resident->update([
            'resident_id' => 'RHCA' . str_pad($resident->id, 3, '0', STR_PAD_LEFT),
        ]);

        return response()->json($resident->fresh(), 201);
    }

}