<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Apprenant;
use Spatie\Permission\Models\Role;

class AuthController extends Controller
{
    /**
     * Authentification pour apprenants et utilisateurs classiques.
     */
public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required|string|min:6',
        'remember' => 'boolean',
    ]);

    // Logout from any existing sessions first
    // $this->logout($request); // Commented out to prevent CSRF token invalidation

    // 1. Apprenant ?
    $apprenant = \App\Models\Apprenant::where('email', $credentials['email'])->first();
    if ($apprenant && \Hash::check($credentials['password'], $apprenant->password)) {
        if (method_exists($apprenant, 'hasRole') && $apprenant->hasRole('Apprenant')) {
            Auth::guard('apprenants')->login($apprenant, $request->boolean('remember'));
            return response()->json([
                'message' => 'Connexion réussie !',
                'role' => 'apprenant',
                'redirect_url' => '/formation',
            ], 200);
        } else {
            return response()->json([
                'message' => "Vous n'avez pas le rôle apprenant.",
            ], 403);
        }
    }

    // 2. User classique/Formateur/Admin
    $user = \App\Models\User::where('email', $credentials['email'])->first();
    if ($user && \Hash::check($credentials['password'], $user->password)) {

        // Check if user is active
        if ($user->isActive == 0) {
            return response()->json([
                'message' => 'Votre compte est désactivé.',
            ], 403);
        }

        // Administrateur
        if (method_exists($user, 'hasRole') && $user->hasRole('Administrateur')) {
            Auth::guard('web')->login($user, $request->boolean('remember'));
            return response()->json([
                'message' => 'Connexion réussie !',
                'role' => 'administrateur',
                'redirect_url' => '/dashboard-admin',
            ], 200);
        }

        // → Refusé ou en attente
        if ($user->formateur_status === 'pending') {
            return response()->json([
                'message' => 'Votre demande est en attente de validation.',
            ], 403);
        }
        if ($user->formateur_status === 'rejected') {
            return response()->json([
                'message' => 'Votre demande a été refusée.',
            ], 403);
        }
        // → Accepté mais pas encore validé via code = redirection vers code
        if ($user->isPendingFormateur()) {
            // Ne connecte PAS l'utilisateur ici
            Auth::guard('web')->login($user, $request->boolean('remember'));
            return response()->json([
                'message' => 'Veuillez valider votre code de vérification.',
                'role' => 'pending_formateur',
                'redirect_url' => '/saisir-code',
            ], 200);
        }
        // Le formateur a validé le code ET a déjà le rôle "Formateur"
        if ($user->isApprovedFormateur()) {
            Auth::guard('web')->login($user, $request->boolean('remember'));
            return response()->json([
                'message' => 'Connexion réussie !',
                'role' => 'formateur',
                'redirect_url' => '/dashboard-trainer',
            ], 200);
        }
        // Cas limite, profil sans rôle ou incohérent
        return response()->json([
            'message' => "Votre compte n'est pas autorisé à se connecter ici.",
        ], 403);
    }

    // Mauvais identifiants
    return response()->json([
        'message' => 'Identifiants invalides.',
    ], 401);
}


public function verifyCode(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'code' => 'required|string',
    ]);

    $user = \App\Models\User::where('email', $request->email)
        ->where('formateur_status', 'approved')
        ->where('verification_code', $request->code)
        ->first();

    if ($user) {
        // Ensure the Formateur role exists (prevents RoleDoesNotExist exceptions)
        try {
            Role::firstOrCreate([
                'name' => 'Formateur',
                'guard_name' => 'web',
            ]);
        } catch (\Exception $e) {
            \Log::error('Erreur création rôle Formateur: ' . $e->getMessage());
            return response()->json(['message' => 'Erreur serveur lors de l\'attribution du rôle.'], 500);
        }

        // Assigne le rôle formateur et connecte l'utilisateur
        try {
            if (method_exists($user, 'assignRole')) {
                $user->assignRole('Formateur');
            }
        } catch (\Exception $e) {
            \Log::error('Erreur assignRole: ' . $e->getMessage());
            return response()->json(['message' => 'Erreur lors de l\'assignation du rôle.'], 500);
        }

        Auth::guard('web')->login($user);
        // Activer le compte lors de la vérification du code
        $user->isActive = 1;
        $user->verification_code = null;
        $user->save();
        return response()->json([
            'message' => 'Code vérifié, accès autorisé.',
            'redirect_url' => '/dashboard-trainer'
        ], 200);
    }

    return response()->json(['message' => 'Code incorrect ou expiré.'], 401);
}

public function logout(Request $request)
{
    // Déconnexion pour apprenants
    if (Auth::guard('apprenants')->check()) {
        Auth::guard('apprenants')->logout();
    }

    // Déconnexion pour utilisateurs classiques (web)
    if (Auth::guard('web')->check()) {
        Auth::guard('web')->logout();
    }

    // Invalider la session
    $request->session()->invalidate();
    // $request->session()->regenerateToken(); // Commented out to prevent CSRF token mismatch on subsequent login

    // Clear any frontend localStorage via response header
    return response()->json([
        'message' => 'Déconnexion réussie.',
        'redirect_url' => '/',
        'clear_local_storage' => true
    ], 200);
}

}