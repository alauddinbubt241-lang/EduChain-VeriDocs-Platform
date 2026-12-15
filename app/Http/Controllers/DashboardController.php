<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Document;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $documents = $user->role === 'student'
            ? Document::where('user_id', $user->id)->latest()->get()
            : Document::with('user')->latest()->get();
        $pendingCount = Document::where('status', 'pending')->count();
        $userCount = $user->role === 'admin' ? User::count() : null;
        $logs = $user->role === 'admin' ? ActivityLog::with('user')->latest()->take(20)->get() : collect();
        return view('dashboard', compact('documents','pendingCount','userCount','logs'));
    }
}
