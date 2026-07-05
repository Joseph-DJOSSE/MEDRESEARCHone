<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class ProjectController extends Controller
{
    public function index()
    {
        $myProjects = Project::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        $sharedProjects = Project::whereHas('sharedUsers', function ($query) {
            $query->where('user_id', Auth::id());
        })->orderBy('created_at', 'desc')->get();

        $projects = $myProjects->merge($sharedProjects)->unique('id');

        $activeProject = Session::get('active_project_id');
        $activeProjectData = null;

        if ($activeProject) {
            $activeProjectData = Project::where('user_id', Auth::id())
                ->where('id', $activeProject)
                ->first();

            if (!$activeProjectData) {
                $activeProjectData = Project::whereHas('sharedUsers', function ($query) {
                    $query->where('user_id', Auth::id());
                })->where('id', $activeProject)->first();
            }
        }

        return view('projects.index', compact('projects', 'activeProjectData', 'myProjects', 'sharedProjects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'color'       => 'nullable|string|max:7',
        ]);

        $user = Auth::user();

        // Vérification de la limite de projets
        if (!$user->canCreateProject()) {
            return redirect()->route('subscription.index')
                ->with('error', 'Vous avez atteint votre limite de 3 projets gratuits. Passez à l\'offre illimitée pour créer davantage de projets.');
        }

        $project = new Project($validated);
        $project->project_key = Project::generateProjectKey();
        $project->user_id = $user->id;
        $project->status = 'actif';
        $project->color = $request->color ?? '#0d6efd';
        $project->save();

        ActivityLog::log('project_created', $project, "Projet '{$project->name}' créé");

        return redirect()->route('projects.index')
            ->with('success', 'Projet créé avec succès !');
    }

    public function show(Project $project)
    {
        if ($project->user_id !== Auth::id() && !$project->hasAccess(Auth::id())) {
            abort(403, 'Vous n\'avez pas accès à ce projet.');
        }

        $totalPatients = $project->patients()->count();
        $patientsToday = $project->patients()->whereDate('created_at', today())->count();
        $femmes = $project->patients()->where('sexe', 'Femme')->count();
        $hommes = $project->patients()->where('sexe', 'Homme')->count();
        $recentPatients = $project->patients()->orderBy('created_at', 'desc')->take(10)->get();

        $availableUsers = User::where('id', '!=', Auth::id())
            ->where('is_active', true)
            ->get();

        return view('projects.show', compact(
            'project', 'totalPatients', 'patientsToday',
            'femmes', 'hommes', 'recentPatients', 'availableUsers'
        ));
    }

    public function edit(Project $project)
    {
        if ($project->user_id !== Auth::id() && !$project->canAdmin(Auth::id())) {
            abort(403, 'Vous n\'avez pas la permission de modifier ce projet.');
        }

        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        if ($project->user_id !== Auth::id() && !$project->canAdmin(Auth::id())) {
            abort(403, 'Vous n\'avez pas la permission de modifier ce projet.');
        }

        $validated = $request->validate([
            'name'               => 'required|string|max:255',
            'description'        => 'nullable|string',
            'status'             => 'required|in:actif,archivé,terminé',
            'color'              => 'nullable|string|max:7',
            'show_nom'           => 'nullable|boolean',
            'show_prenom'        => 'nullable|boolean',
            'show_age'           => 'nullable|boolean',
            'show_sexe'          => 'nullable|boolean',
            'show_telephone'     => 'nullable|boolean',
            'show_email'         => 'nullable|boolean',
            'show_adresse'       => 'nullable|boolean',
            'show_birth_date'    => 'nullable|boolean',
            'show_diagnostic'    => 'nullable|boolean',
            'show_traitement'    => 'nullable|boolean',
            'show_observation'   => 'nullable|boolean',
            'required_telephone' => 'nullable|boolean',
            'required_email'     => 'nullable|boolean',
            'required_adresse'   => 'nullable|boolean',
            'required_birth_date'=> 'nullable|boolean',
            'required_diagnostic'=> 'nullable|boolean',
            'required_traitement'=> 'nullable|boolean',
            'required_observation'=> 'nullable|boolean',
        ]);

        $fields = [
            'show_nom', 'show_prenom', 'show_age', 'show_sexe',
            'show_telephone', 'show_email', 'show_adresse', 'show_birth_date',
            'show_diagnostic', 'show_traitement', 'show_observation',
            'required_telephone', 'required_email', 'required_adresse',
            'required_birth_date', 'required_diagnostic', 'required_traitement',
            'required_observation'
        ];

        foreach ($fields as $field) {
            $validated[$field] = $request->has($field);
        }

        $oldData = $project->toArray();
        $project->update($validated);

        ActivityLog::log('project_updated', $project, "Projet '{$project->name}' modifié", [
            'old' => $oldData,
            'new' => $project->toArray()
        ]);

        return redirect()->route('projects.index')
            ->with('success', 'Projet mis à jour avec succès.');
    }

    public function destroy(Project $project)
    {
        if ($project->user_id !== Auth::id()) {
            abort(403, 'Vous n\'êtes pas autorisé à supprimer ce projet.');
        }

        $name = $project->name;
        $patientCount = $project->patients()->count();

        try {
            $project->patients()->each(function ($patient) {
                $patient->fieldValues()->delete();
            });
            $project->patients()->delete();
            $project->sharedUsers()->detach();
            $project->fields()->delete();
            $project->delete();

            ActivityLog::log('project_deleted', null, "Projet '{$name}' supprimé avec " . $patientCount . " patients");

            if (Session::get('active_project_id') == $project->id) {
                Session::forget('active_project_id');
            }

            $message = "✅ Projet '{$name}' supprimé avec succès.";
            if ($patientCount > 0) {
                $message .= " ($patientCount patients ont été supprimés)";
            }

            return redirect()->route('projects.index')
                ->with('success', $message);
        } catch (\Exception $e) {
            \Log::error('Erreur suppression projet : ' . $e->getMessage());
            return redirect()->route('projects.index')
                ->with('error', '❌ Erreur lors de la suppression : ' . $e->getMessage());
        }
    }

    public function select(Project $project)
    {
        if ($project->user_id !== Auth::id() && !$project->hasAccess(Auth::id())) {
            abort(403);
        }

        Session::put('active_project_id', $project->id);

        ActivityLog::log('project_selected', $project, "Projet '{$project->name}' sélectionné");

        return redirect()->route('dashboard')
            ->with('success', 'Projet "' . $project->name . '" sélectionné.');
    }

    public function deselect()
    {
        Session::forget('active_project_id');

        return redirect()->route('projects.index')
            ->with('success', 'Projet désélectionné.');
    }

    // ============================================================
    // MÉTHODES DE PARTAGE
    // ============================================================

    public function share(Request $request, Project $project)
    {
        if ($project->user_id !== Auth::id() && !$project->canAdmin(Auth::id())) {
            abort(403, 'Vous n\'avez pas la permission de partager ce projet.');
        }

        $request->validate([
            'user_id'    => 'required|exists:users,id',
            'permission' => 'required|in:view,edit,admin',
        ]);

        $user = User::find($request->user_id);

        if ($project->shareWith($user->id, $request->permission)) {
            ActivityLog::log('project_shared', $project, "Projet '{$project->name}' partagé avec {$user->name} (".$request->permission.")");
            return redirect()->back()->with('success', "Le projet a été partagé avec {$user->name}.");
        }

        return redirect()->back()->with('error', 'Cet utilisateur a déjà accès au projet.');
    }

    public function updatePermission(Request $request, Project $project, User $user)
    {
        if ($project->user_id !== Auth::id() && !$project->canAdmin(Auth::id())) {
            abort(403, 'Vous n\'avez pas la permission de modifier les permissions.');
        }

        $request->validate([
            'permission' => 'required|in:view,edit,admin',
        ]);

        if ($project->updatePermission($user->id, $request->permission)) {
            ActivityLog::log('permission_updated', $project, "Permission de {$user->name} modifiée en ".$request->permission." sur le projet '{$project->name}'");
            return redirect()->back()->with('success', "La permission de {$user->name} a été modifiée.");
        }

        return redirect()->back()->with('error', 'Erreur lors de la modification de la permission.');
    }

    public function removeAccess(Project $project, User $user)
    {
        if ($project->user_id !== Auth::id() && !$project->canAdmin(Auth::id())) {
            abort(403, 'Vous n\'avez pas la permission de retirer l\'accès.');
        }

        if ($project->removeAccess($user->id)) {
            ActivityLog::log('access_removed', $project, "Accès retiré à {$user->name} sur le projet '{$project->name}'");
            return redirect()->back()->with('success', "L'accès de {$user->name} a été retiré.");
        }

        return redirect()->back()->with('error', 'Erreur lors du retrait de l\'accès.');
    }
}