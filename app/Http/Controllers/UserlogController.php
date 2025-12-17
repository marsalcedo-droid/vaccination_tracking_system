<?php

namespace App\Http\Controllers;

use App\Models\UserLog;
use Illuminate\Http\Request;

class UserLogController extends Controller
{
    // ✅ List all logs
    public function index()
    {
        $logs = UserLog::with('user')->latest()->paginate(10);
        return view('userlogs.index', compact('logs'));
    }

    // ✅ Show single log details
    public function show($id)
    {
        $log = UserLog::with('user')->findOrFail($id);
        return view('userlogs.show', compact('log'));
    }
}
