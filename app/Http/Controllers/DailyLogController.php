<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\DailyLog;

class DailyLogController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        // Get user's log
        $myLogs = DailyLog::where('user_id', $user->id)
                    ->latest()
                    ->get();

        $subordinateLogs = DailyLog::with('user')
                    ->whereHas('user', function($q) use ($user) {
                        $q->where('supervisor_id', $user->id);
                    })
                    ->orderByRaw("FIELD(status, 'Pending', 'Approved', 'Rejected')")
                    ->latest()
                    ->get();

        return view('dashboard', compact('myLogs', 'subordinateLogs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'activity' => 'required|string'
        ]);

        DailyLog::create([
            'user_id' => Auth::id(),
            'date' => $request->date,
            'activity' => $request->activity,
            'status' => 'Pending'
        ]);

        return back()->with('success', 'Log berhasil disimpan.');
    }

    public function verificationIndex()
    {
        // Get log from user yang supervisor_id nya adalah user yang sedang login
        $subordinateLogs = DailyLog::whereHas('user', function($q) {
            $q->where('supervisor_id', Auth::id());
        })->orderBy('status', 'asc')->latest()->get();

        return view('logs.verification', compact('subordinateLogs'));
    }

    public function verify(Request $request, $id)
    {
        $log = DailyLog::with('user')->findOrFail($id);
        
        // Cek apakah user pemilik log masih ada or not
        if (!$log->user) {
            return response()->json(['message' => 'User pemilik log tidak ditemukan'], 404);
        }

        // Security check
        if ($log->user->supervisor_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $log->update([
            'status' => $request->status,
            'verified_at' => now()
        ]);

        return response()->json(['message' => 'Status updated', 'status' => $request->status]);
    }
}
