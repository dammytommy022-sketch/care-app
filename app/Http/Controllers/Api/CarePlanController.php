<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CarePlan;

class CarePlanController extends Controller
{
    public function index()
    {
        return response()->json(
            CarePlan::with('resident')
                ->latest()
                ->get()
        );
    }
}

