<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Project;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function index()
    {
        $projectId = Session::get('active_project_id');
        $project = null;

        if ($projectId) {
            $project = Project::where('user_id', Auth::id())
                ->where('id', $projectId)
                ->first();
        }

        if (!$project) {
            return redirect()->route('projects.index')
                ->with('info', 'Veuillez sélectionner un projet pour commencer.');
        }

        $totalPatients = Patient::where('user_id', Auth::id())
            ->where('project_id', $project->id)
            ->count();

        $patientsToday = Patient::where('user_id', Auth::id())
            ->where('project_id', $project->id)
            ->whereDate('created_at', today())
            ->count();

        $femmes = Patient::where('user_id', Auth::id())
            ->where('project_id', $project->id)
            ->where('sexe', 'Femme')
            ->count();

        $hommes = Patient::where('user_id', Auth::id())
            ->where('project_id', $project->id)
            ->where('sexe', 'Homme')
            ->count();

        $recentPatients = Patient::where('user_id', Auth::id())
            ->where('project_id', $project->id)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('dashboard.index', compact(
            'project', 'totalPatients', 'patientsToday',
            'femmes', 'hommes', 'recentPatients'
        ));
    }

    public function apiProjectStats($projectId)
    {
        $project = Project::where('user_id', Auth::id())
            ->where('id', $projectId)
            ->first();

        if (!$project) {
            return response()->json(['error' => 'Project not found'], 404);
        }

        $stats = [
            'total' => $project->patients()->count(),
            'today' => $project->patients()->whereDate('created_at', today())->count(),
            'femmes' => $project->patients()->where('sexe', 'Femme')->count(),
            'hommes' => $project->patients()->where('sexe', 'Homme')->count(),
        ];

        return response()->json($stats);
    }
}