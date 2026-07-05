<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            // Rediriger vers la page de connexion avec un message d'erreur générique
            return redirect()->route('login')
                ->with('error', 'Une erreur est survenue lors de la création du compte. Veuillez réessayer.');
        }

        try {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'researcher',
                'is_active' => false, // Compte inactif par défaut
                'subscription_status' => 'free',
                'project_limit' => 3,
            ]);

            ActivityLog::log('user_registered', $user, "Nouvel utilisateur '{$user->name}' inscrit (en attente d'activation)");

            // Message de succès avec lien WhatsApp
            $message = 'Votre compte a été créé. Veuillez contacter l\'administrateur sur WhatsApp pour activer votre compte : ' .
                       '<a href="https://wa.me/22395753061" target="_blank">+22395753061</a>';

            return redirect()->route('login')
                ->with('success', $message);
        } catch (\Exception $e) {
            // En cas d'erreur, rediriger vers login avec un message générique
            return redirect()->route('login')
                ->with('error', 'Une erreur est survenue lors de la création du compte. Veuillez réessayer.');
        }
    }
}