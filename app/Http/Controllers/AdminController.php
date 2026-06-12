<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use App\Models\AuditLog; // 1. Imported the new AuditLog model

class AdminController extends Controller
{
    public function showLogin() 
    { 
        return view('admin.login'); 
    }

    public function login(Request $request)
    {
        if ($request->email === 'admin' && $request->password === 'admin') {
            Session::put('admin_logged_in', true);
            return redirect()->route('admin.dashboard');
        }
        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function dashboard()
    {
        if (!session()->has('admin_logged_in')) return redirect()->route('admin.login');

        // Fetch users and count their added movies/tasks
        $users = User::withCount('movies')->get();
        
        // Prepare data for Roles Pie Chart
        $chartData = [
            'users' => $users->where('is_admin', false)->count(),
            'admins' => $users->where('is_admin', true)->count(),
        ];

        // 2. CHANGED: Replaced text file logs with live database logs
        $logs = AuditLog::with('user')
            ->latest()
            ->take(50)
            ->get();

        // Returns to resources/views/admin/dashboard.blade.php
        return view('admin.dashboard', compact('users', 'logs', 'chartData'));
    }
}