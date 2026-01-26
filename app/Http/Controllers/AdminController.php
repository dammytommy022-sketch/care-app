<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;


class AdminController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalUsers' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'managers' => User::where('role', 'manager')->count(),
            'workers' => User::where('role', 'worker')->count(),
            'activities' => [
                ['action' => 'System initialized', 'by' => 'System', 'time' => 'Just now'],
            ],
        ]);
    }
}
