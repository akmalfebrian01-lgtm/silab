<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::latest();

        if ($request->filled('user_type')) {
            $query->where('user_type', $request->user_type);
        }

        $logs = $query->take(100)->get();

        $stats = [
            'total' => ActivityLog::count(),
            'admin' => ActivityLog::where('user_type', 'admin')->count(),
            'guru' => ActivityLog::where('user_type', 'guru')->count(),
            'siswa' => ActivityLog::where('user_type', 'siswa')->count(),
        ];

        return view('activity_log.index', compact('logs', 'stats'));
    }
}
