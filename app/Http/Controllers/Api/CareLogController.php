<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CareLog;
use Illuminate\Http\Request;

class CareLogController extends Controller
{
    public function index(Request $request)
    {
        $limit = $request->query('limit', 20);

        return response()->json(
            CareLog::with(['resident', 'creator'])
                ->latest()
                ->limit($limit)
                ->get()
        );
    }
}

