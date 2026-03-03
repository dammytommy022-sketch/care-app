<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show()
    {
        return view('profile.profile');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'phone'            => 'nullable|string',
            'position'         => 'nullable|string',
            'department'       => 'nullable|string',
            'shift'            => 'nullable|string',
            'shift_start_time' => 'nullable|string',
            'shift_end_time'   => 'nullable|string',
            'start_date'       => 'nullable|date',
        ]);

        $user = auth()->user();
        $user->name = $validated['name'];
        $user->profile = [
            'phone'            => $validated['phone'] ?? null,
            'position'         => $validated['position'] ?? null,
            'department'       => $validated['department'] ?? null,
            'shift'            => $validated['shift'] ?? null,
            'shift_start_time' => $validated['shift_start_time'] ?? null,
            'shift_end_time'   => $validated['shift_end_time'] ?? null,
            'start_date'       => $validated['start_date'] ?? null,
        ];
        $user->save();

        return back()->with('success', 'Profile updated successfully');
    }
}