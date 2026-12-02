<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')->latest();

        if ($request->filled('modul')) {
            $query->where('modul', $request->query('modul'));
        }

        $logs = $query->paginate(15)->withQueryString();
        $modules = ActivityLog::select('modul')->distinct()->pluck('modul');

        return view('activity_logs.index', compact('logs', 'modules'));
    }
}
