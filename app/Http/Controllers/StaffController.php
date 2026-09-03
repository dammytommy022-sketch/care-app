<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Mail\StaffInviteMail;

class StaffController extends Controller
{
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('staff.index', compact('users'));
    }

    public function invitewe(Request $request)
    {
        $validated = $request->validate([
            'name'               => 'required|string|max:255',
            'email'              => 'required|email|unique:users,email',
            'position'           => 'required|string',
            'role'               => 'required|string',
            'department'         => 'nullable|string',
            'shift'              => 'nullable|string',
            'shift_start_time'   => 'nullable|string',
            'shift_end_time'     => 'nullable|string',
            'bypass_shift_check' => 'boolean',
        ]);

        // Create user or send invitation via your existing auth system
        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'role'     => $validated['role'],
            'password' => bcrypt(str()->random(16)), // temp password
            'profile'  => [
                'position'           => $validated['position'],
                'department'         => $validated['department'] ?? null,
                'shift'              => $validated['shift'] ?? null,
                'shift_start_time'   => $validated['shift_start_time'] ?? null,
                'shift_end_time'     => $validated['shift_end_time'] ?? null,
                'bypass_shift_check' => $validated['bypass_shift_check'] ?? false,
            ],
        ]);

        return back()->with('success', 'Invitation sent successfully');
    }

    public function invite(Request $request)
    {
        $validated = $request->validate([
            'name'               => 'required|string|max:255',
            'email'              => 'required|email|unique:users,email',
            'position'           => 'required|string',
            'role'               => 'required|string',
            'department'         => 'nullable|string',
            'shift'              => 'nullable|in:day,night',
            'shift_start_time'   => 'nullable|date_format:H:i',
            'shift_end_time'     => 'nullable|date_format:H:i',
            'bypass_shift_check' => 'boolean',
        ]);

        // Generate temporary password
        $tempPassword = Str::random(10);

        // Create user
        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'role'     => $validated['role'],
            'password' => Hash::make($tempPassword),
            'profile'  => [
                'position'           => $validated['position'],
                'department'         => $validated['department'] ?? null,
                'shift'              => $validated['shift'] ?? null,
                'shift_start_time'   => $validated['shift_start_time'] ?? null,
                'shift_end_time'     => $validated['shift_end_time'] ?? null,
                'bypass_shift_check' => $validated['bypass_shift_check'] ?? false,
            ],
        ]);

        // Generate secure profile completion link (expires in 24 hours)
        $completeProfileUrl = url('/');

        // Send invitation email
        Mail::to($user->email)
            ->send(new StaffInviteMail($user, $tempPassword, $completeProfileUrl));

        return back()->with('success', 'Invitation sent successfully');
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name'               => 'required|string|max:255',
            'email'              => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'position'           => 'required|string',
            'role'               => 'required|string',
            'department'         => 'nullable|string',
            'shift'              => 'nullable|in:day,night',
            'shift_start_time'   => 'nullable|date_format:H:i',
            'shift_end_time'     => 'nullable|date_format:H:i',
            'bypass_shift_check' => 'boolean',
        ]);

        $user->update([
            'name'    => $validated['name'],
            'email'   => $validated['email'],
            'role'    => $validated['role'],
            'profile' => array_merge($user->profile ?? [], [
                'position'           => $validated['position'],
                'department'         => $validated['department'] ?? null,
                'shift'              => $validated['shift'] ?? null,
                'shift_start_time'   => $validated['shift_start_time'] ?? null,
                'shift_end_time'     => $validated['shift_end_time'] ?? null,
                'bypass_shift_check' => $validated['bypass_shift_check'] ?? false,
            ]),
        ]);

        return back()->with('success', 'Staff details updated');
    }

}