<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index()
    {
        // Ambil log terbaru, urutkan dari yang paling baru
        $logs = ActivityLog::with('user')->latest()->paginate(15);
        
        return view('index', compact('logs'));
    }
}