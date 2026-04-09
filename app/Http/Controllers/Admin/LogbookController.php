<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Logbook;
use App\Models\User;
use Illuminate\Http\Request;

class LogbookController extends Controller
{
    public function index(Request $request)
    {
        $query = Logbook::with(['user', 'verifier', 'details']);

        if ($request->filled('staff_id')) {
            $query->where('user_id', $request->staff_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tanggal_dari')) {
            $query->where('tanggal', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->where('tanggal', '<=', $request->tanggal_sampai);
        }

        $logbooks  = $query->latest('tanggal')->paginate(20)->withQueryString();
        $staffList = User::where('role', 'staff')->orderBy('name')->get();

        return view('admin.logbooks.index', compact('logbooks', 'staffList'));
    }

    public function show(Logbook $logbook)
    {
        $logbook->load('user', 'details', 'verifier');

        return view('admin.logbooks.show', compact('logbook'));
    }

    public function activityLogs(Request $request)
    {
        $logs = ActivityLog::with('user')
            ->latest()
            ->paginate(30);

        return view('admin.activity_logs', compact('logs'));
    }
}
