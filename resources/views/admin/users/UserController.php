<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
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

    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $role = $request->input('role', '');

        $users = User::query()
            ->when($search, function ($query, $search) {
                return $query->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            })
            ->when($role, function ($query, $role) {
                return $query->where('role', $role);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $stats = [
            'total' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'researchers' => User::where('role', 'researcher')->count(),
            'active' => User::where('is_active', true)->count(),
            'inactive' => User::where('is_active', false)->count(),
        ];

        return view('admin.users.index', compact('users', 'stats', 'search', 'role'));
    }

    public function pending()
    {
        $users = User::where('is_active', false)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $stats = [
            'pending' => User::where('is_active', false)->count(),
            'active' => User::where('is_active', true)->count(),
            'total' => User::count(),
        ];

        return view('admin.users.pending', compact('users', 'stats'));
    }

    public function show(User $user)
    {
        $user->load('projects', 'patients', 'activityLogs');

        $stats = [
            'total_projects' => $user->projects()->count(),
            'total_patients' => $user->patients()->count(),
            'total_logs' => $user->activityLogs()->count(),
            'last_login' => $user->last_login_at ? $user->last_login_at->format('d/m/Y H:i') : 'Jamais',
        ];

        return view('admin.users.show', compact('user', 'stats'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,researcher',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_active' => $request->has('is_active'),
            'subscription_status' => 'free',
            'project_limit' => 3,
        ]);

        ActivityLog::log('user_created', $user, "Utilisateur '{$user->name}' créé par " . auth()->user()->name);

        return redirect()->route('admin.users.index')
            ->with('success', "✅ Utilisateur '{$user->name}' créé avec succès.");
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,researcher',
            'is_active' => 'nullable|boolean',
            'password' => 'nullable|string|min:8|confirmed',
            'subscription_status' => 'required|in:free,unlimited',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'is_active' => $request->has('is_active'),
            'subscription_status' => $request->subscription_status,
            'project_limit' => $request->subscription_status === 'unlimited' ? null : 3,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $oldData = $user->toArray();
        $user->update($data);

        ActivityLog::log('user_updated', $user, "Utilisateur '{$user->name}' modifié par " . auth()->user()->name, [
            'old' => $oldData,
            'new' => $user->toArray()
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "✅ Utilisateur '{$user->name}' modifié avec succès.");
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', "❌ Vous ne pouvez pas supprimer votre propre compte.");
        }

        $name = $user->name;
        $user->delete();

        ActivityLog::log('user_deleted', null, "Utilisateur '{$name}' supprimé par " . auth()->user()->name);

        return redirect()->route('admin.users.index')
            ->with('success', "✅ Utilisateur '{$name}' supprimé avec succès.");
    }

    public function activate(User $user)
    {
        $user->is_active = true;
        $user->save();

        ActivityLog::log('user_activated', $user, "Compte '{$user->name}' activé par " . auth()->user()->name);

        return redirect()->route('admin.users.pending')
            ->with('success', "✅ Le compte de '{$user->name}' a été activé.");
    }

    public function reject(User $user)
    {
        $name = $user->name;
        $user->delete();

        ActivityLog::log('user_rejected', null, "Compte '{$name}' rejeté par " . auth()->user()->name);

        return redirect()->route('admin.users.pending')
            ->with('success', "✅ Le compte de '{$name}' a été rejeté.");
    }

    public function toggleStatus(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', "❌ Vous ne pouvez pas modifier votre propre statut.");
        }

        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'activé' : 'désactivé';

        ActivityLog::log('user_status_toggled', $user, "Utilisateur '{$user->name}' {$status} par " . auth()->user()->name);

        return redirect()->route('admin.users.index')
            ->with('success', "✅ Utilisateur '{$user->name}' {$status} avec succès.");
    }

    public function resetPassword(Request $request, User $user)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user->password = Hash::make($request->password);
        $user->save();

        ActivityLog::log('password_reset', $user, "Mot de passe de '{$user->name}' réinitialisé par " . auth()->user()->name);

        return redirect()->route('admin.users.index')
            ->with('success', "✅ Mot de passe de '{$user->name}' réinitialisé avec succès.");
    }

    public function activityLogs()
    {
        $logs = ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(30);

        return view('admin.activity-logs', compact('logs'));
    }

    public function exportActivityLogs()
    {
        $logs = ActivityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        $filename = 'journal_activite_' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($logs) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Date', 'Utilisateur', 'Action', 'Description', 'IP']);
            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->created_at->format('d/m/Y H:i'),
                    $log->user ? $log->user->name : 'Système',
                    $log->action,
                    $log->description,
                    $log->ip_address ?? '-',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Mettre à jour le statut d'abonnement d'un utilisateur (NOUVEAU)
     */
    public function updateSubscription(Request $request, User $user)
    {
        $request->validate([
            'subscription_status' => 'required|in:free,unlimited',
        ]);

        $user->subscription_status = $request->subscription_status;
        if ($request->subscription_status === 'free') {
            $user->project_limit = 3;
        } else {
            $user->project_limit = null;
        }
        $user->save();

        ActivityLog::log('subscription_updated', $user, "Statut d'abonnement de {$user->name} modifié en {$request->subscription_status}");

        return redirect()->route('admin.users.index')
            ->with('success', "✅ Statut d'abonnement de {$user->name} mis à jour.");
    }
}