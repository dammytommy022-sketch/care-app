<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resident;
use App\Models\CarePlan;

class CarePlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Resident $resident)
    {
        //dd($request);
        $validated = $request->validate([
            'title' => 'required|string',
            'goal' => 'required|string',
            'category' => 'required|string',
            'frequency' => 'nullable|string',
            'priority' => 'nullable|string',
            'status' => 'nullable|string',
            'start_date' => 'nullable|date',
            'review_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'interventions' => 'nullable|array',
        ]);

         CarePlan::create([
            'resident_id' => $request['resident_id'],
            'plan_info' => [
                'title' => $validated['title'],
                'goal' => $validated['goal'],
                'category' => $validated['category'],
                'frequency' => $validated['frequency'] ?? 'daily',
                'priority' => $validated['priority'] ?? 'medium',
                'status' => $validated['status'] ?? 'active',
                'start_date' => $validated['start_date'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'interventions' => $validated['interventions'] ?? [],
            ],

            'review_info' => [
                'review_date' => $validated['review_date'] ?? null,
            ]
        ]);

        //dd($request);
        // $resident->carePlans()->create([
        //     'plan_info' => [
        //         'title' => $validated['title'],
        //         'goal' => $validated['goal'],
        //         'category' => $validated['category'],
        //         'frequency' => $validated['frequency'] ?? 'daily',
        //         'priority' => $validated['priority'] ?? 'medium',
        //         'status' => $validated['status'] ?? 'active',
        //         'start_date' => $validated['start_date'] ?? null,
        //         'notes' => $validated['notes'] ?? null,
        //         'interventions' => $validated['interventions'] ?? [],
        //     ],

        //     'review_info' => [
        //         'review_date' => $validated['review_date'] ?? null,
        //     ]
        // ]);

        return back()->with('success', 'Care Plan Created Successfully');
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Resident $resident, CarePlan $careplan)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'goal' => 'required|string',
            'category' => 'required|string',
            'frequency' => 'nullable|string',
            'priority' => 'nullable|string',
            'status' => 'nullable|string',
            'start_date' => 'nullable|date',
            'review_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'interventions' => 'nullable|array',
        ]);

        $careplan->update([
            'plan_info' => [
                'title' => $validated['title'],
                'goal' => $validated['goal'],
                'category' => $validated['category'],
                'frequency' => $validated['frequency'] ?? 'daily',
                'priority' => $validated['priority'] ?? 'medium',
                'status' => $validated['status'] ?? 'active',
                'start_date' => $validated['start_date'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'interventions' => $validated['interventions'] ?? [],
            ],
            'review_info' => [
                'review_date' => $validated['review_date'] ?? null,
            ]
        ]);

        return back()->with('success', 'Care Plan Updated Successfully');
    }

    public function destroy(Resident $resident, CarePlan $careplan)
    {
        // Safety check - make sure the careplan belongs to this resident
        if ($careplan->resident_id !== $resident->id) {
            abort(403, 'This care plan does not belong to this resident.');
        }

        $careplan->delete();

        return back()->with('success', 'Care Plan Deleted Successfully');
    }
}
