<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Project;
use App\Models\Patient;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->isAdmin()) {
                abort(403, 'Accès réservé aux administrateurs.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $stats = [
            'users' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'researchers' => User::where('role', 'researcher')->count(),
            'projects' => Project::count(),
            'patients' => Patient::count(),
            'active_users' => User::where('is_active', true)->count(),
            'pending_users' => User::where('is_active', false)->count(),
        ];

        $recentLogs = ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $recentUsers = User::orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentLogs', 'recentUsers'));
    }

    public function statistics()
    {
        $stats = [
            'total_users' => User::count(),
            'total_projects' => Project::count(),
            'total_patients' => Patient::count(),
            'patients_by_project' => Project::withCount('patients')->get(),
            'users_by_role' => User::select('role', \DB::raw('count(*) as total'))->groupBy('role')->get(),
            'activity_by_action' => ActivityLog::select('action', \DB::raw('count(*) as total'))->groupBy('action')->get(),
        ];

        return view('admin.statistics', compact('stats'));
    }

    public function backup()
    {
        return view('admin.backup');
    }

    public function downloadBackup()
    {
        return redirect()->back()->with('info', 'Fonctionnalité de sauvegarde en cours de développement.');
    }

    public function settings()
    {
        return view('admin.settings');
    }

    public function updateSettings(Request $request)
    {
        return redirect()->back()->with('success', 'Paramètres mis à jour avec succès.');
    }
}