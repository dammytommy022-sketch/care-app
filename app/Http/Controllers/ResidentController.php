<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\User;
use Illuminate\Http\Request;

class ResidentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $residents = Resident::with('building')
            ->when($search, function ($q) use ($search) {
                $q->where('basic_info->first_name', 'like', "%{$search}%")
                    ->orWhere('basic_info->last_name', 'like', "%{$search}%")
                    ->orWhere('placement_info->room_number', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return view('residents.index', compact('residents', 'search'));
    }

    public function store(Request $request)
    {
        //dd($request->all());
        $validated = $request->validate([
            'basic_info' => 'required|array',
            'building_id' => 'nullable|exists:buildings,id',
            'placement_info' => 'nullable|array',
            'guardian_info' => 'nullable|array',
            'medical_info' => 'nullable|array',
        ]);

        $lastResident = \App\Models\Resident::where('resident_id', 'like', 'RHCA%')
            ->orderBy('resident_id', 'desc')
            ->first();

        $nextNumber = $lastResident
            ? intval(substr($lastResident->resident_id, 4)) + 1
            : 1;

        $resident_id = 'RHCA' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        $resident = Resident::create([
            'resident_id' => $resident_id,
            'basic_info' => $validated['basic_info'],
            'building_id' => $validated['building_id'] ?? null,
            'placement_info' => $validated['placement_info'] ?? null,
            'guardian_info' => $validated['guardian_info'] ?? null,
            'medical_info' => $validated['medical_info'] ?? null,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('residents.index')->with('success', 'Resident added successfully');

    }

    public function edit(Resident $resident)
    {
        return response()->json([
            'id' => $resident->id,
            'building_id' => $resident->building_id,
            'basic_info' => [
                'first_name' => $resident->basic_info['first_name'],
                'last_name' => $resident->basic_info['last_name'],
                'date_of_birth' => $resident->basic_info['date_of_birth'],
                'status' => $resident->basic_info['status'],
            ],
            'placement_info' => [
                'room_number' => $resident->placement_info['room_number'] ?? null,
                'admission_date' => $resident->placement_info['admission_date'] ?? null,
            ],
            'guardian_info' => [
                'name' => $resident->guardian_info['name'] ?? null,
                'phone' => $resident->guardian_info['phone'] ?? null,
                'relationship' => $resident->guardian_info['relationship'] ?? null,
            ],
            'medical_info' => [
                'mobility_level' => $resident->medical_info['mobility_level'] ?? null,
                'dietary_requirements' => $resident->medical_info['dietary_requirements'] ?? null,
                'notes' => $resident->medical_info['notes'] ?? null,
            ],
            'medical_conditions' => $resident->medical_info['medical_conditions'] ?? [],
            'allergies' => $resident->medical_info['allergies'] ?? [],
        ]);
    }


    public function update(Request $request, Resident $resident)
    {
        $resident->update($request->all());

        return back()->with('success', 'Resident updated');
    }

    public function assign(Resident $resident)
    {
        $workers = User::where('role', 'worker')->get();
        return view('residents.assign', compact('resident', 'workers'));
    }

    public function storeAssignment(Request $request, Resident $resident)
    {
        $request->validate([
            'worker_id' => 'required|exists:users,id',
        ]);

        $resident->workers()->sync([$request->worker_id]);

        return redirect()->route('residents.index')
            ->with('success', 'Resident assigned successfully');
    }


    public function show(Resident $resident)
    {
        $resident->load([
            'carePlans' => fn($q) => $q->latest(),
            'careLogs' => fn($q) => $q->latest(),
            'activities' => fn($q) => $q->latest(),
        ]);
        
        return view('residents.show', [
            'resident' => $resident,
            'carePlans' => $resident->carePlans,
            'careLogs' => $resident->careLogs,
            'activities' => $resident->activities,
        ]);
    }

}
