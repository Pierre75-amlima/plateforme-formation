<?php

namespace App\Http\Controllers;

use App\Models\Apprenant;
use App\Models\Inscription;
use App\Models\Historique;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class ApprenantController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:apprenants,email',
            'telephone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
                'message' => 'Erreur de validation.'
            ], 422);
        }

        // Création de l'apprenant avec hash du mot de passe
        $apprenant = Apprenant::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'password' => Hash::make($request->password), // <-- Utilise bien 'password'
        ]);

        // Assigner le rôle "Apprenant" (Spatie)
        if (Role::where('name', 'Apprenant')->exists()) {
            $apprenant->assignRole('Apprenant');
        }

        // Journaliser l'inscription générale
        Historique::create([
            'user_id' => $apprenant->id,
            'cour_id' => null, // Pas de cours spécifique pour l'inscription générale
            'action' => 'user_registered',
            'detail' => 'Inscription générale à la plateforme',
            'activity_type' => 'registration',
            'is_completed' => true,
            'progress_percentage' => 100,
            'completed_at' => now(),
        ]);

        // Envoyer notification de confirmation d'inscription
        $apprenant->notify(new \App\Notifications\RegistrationConfirmationNotification($apprenant));

        // Réponse API pour le front (Vue.js)
        return response()->json([
            'message' => 'Inscription réussie !',
            'role' => 'apprenant',
            'redirect_url' => '/login',
        ], 201);
    }

    public function inscrireFormation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cour_id' => 'required|exists:cours,id',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email',
            'telephone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6|confirmed', // Require password
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
                'message' => 'Erreur de validation.'
            ], 422);
        }

        // Vérifier si l'utilisateur est connecté (apprenant ou admin)
        $currentUser = Auth::guard('apprenants')->user() ?: Auth::guard('web')->user();

        // Si l'utilisateur est déjà connecté, utiliser ses informations
        if ($currentUser) {
            $apprenant = $currentUser;
        } else {
            // Vérifier si l'apprenant existe déjà
            $apprenant = Apprenant::where('email', $request->email)->first();

            if (!$apprenant) {
                // Création de l'apprenant s'il n'existe pas
                $apprenant = Apprenant::create([
                    'nom' => $request->nom,
                    'prenom' => $request->prenom,
                    'email' => $request->email,
                    'telephone' => $request->telephone,
                    'password' => Hash::make($request->password), // Use provided password
                ]);

                // Assigner le rôle "Apprenant"
                if (Role::where('name', 'Apprenant')->exists()) {
                    $apprenant->assignRole('Apprenant');
                }
            }
        }

        // Vérifier si l'apprenant est déjà inscrit à cette formation
        $existingInscription = Inscription::where('user_id', $apprenant->id)
            ->where('cour_id', $request->cour_id)
            ->first();

        if ($existingInscription) {
        // Connexion automatique même si déjà inscrit
        Auth::guard('apprenants')->login($apprenant);
            return response()->json([
                'message' => 'Vous êtes déjà inscrit à cette formation.',
                'inscription_id' => $existingInscription->id,
                'redirect_url' => '/dashboard-apprenant',
            ], 200);
        }

        // Créer l'inscription à la formation
        $inscription = Inscription::create([
            'user_id' => $apprenant->id,
            'cour_id' => $request->cour_id,
            'payment_status' => $request->is_free ? 'completed' : 'pending',
            'date_inscription' => now(),
        ]);

        // Journaliser l'inscription à la formation
        Historique::create([
            'user_id' => $apprenant->id,
            'cour_id' => $request->cour_id,
            'action' => 'course_enrolled',
            'detail' => 'Inscription à la formation: ' . \App\Models\Cours::find($request->cour_id)->titre,
            'activity_type' => 'enrollment',
            'is_completed' => true,
            'progress_percentage' => 100,
            'completed_at' => now(),
        ]);

        // Connexion automatique après inscription
        Auth::guard('apprenants')->login($apprenant);

        return response()->json([
            'message' => 'Inscription réussie ! Vous pouvez maintenant accéder à votre formation.',
            'inscription_id' => $inscription->id,
            'redirect_url' => '/dashboard-apprenant',
        ], 201);
    }

    public function getInscriptions()
    {
        $user = Auth::guard('apprenants')->user();
        if (!$user) {
            return response()->json(['error' => 'Non authentifié'], 401);
        }

        $inscriptions = Inscription::with('cour.user')
            ->where('user_id', $user->id)
            ->get();

        // Simuler les certificats (à remplacer par la vraie logique)
        $certificats = $inscriptions->filter(function($inscription) {
            return $inscription->date_completion;
        })->map(function($inscription) {
            return [
                'id' => $inscription->id,
                'cour' => $inscription->cour,
                'date_obtention' => $inscription->date_completion
            ];
        });

        return response()->json([
            'inscriptions' => $inscriptions,
            'certificats' => $certificats
        ]);
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::guard('apprenants')->user();
        if (!$user) {
            return response()->json(['error' => 'Non authentifié'], 401);
        }

        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:apprenants,email,' . $user->id,
            'telephone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validation pour l'upload de fichier
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors(),
                'message' => 'Erreur de validation.'
            ], 422);
        }

        $data = $request->only(['nom', 'prenom', 'email', 'telephone']);

        // Gestion de l'upload de la photo
        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo si elle existe
            if ($user->photo_url && Storage::disk('public')->exists($user->photo_url)) {
                Storage::disk('public')->delete($user->photo_url);
            }

            // Stocker la nouvelle photo
            $photoPath = $request->file('photo')->store('photos', 'public');
            $data['photo_url'] = $photoPath;
        }

        $user->update($data);

        return response()->json([
            'message' => 'Profil mis à jour avec succès.',
            'user' => $user
        ]);
    }

    public function getProfil()
    {
        $user = Auth::guard('apprenants')->user();
        if (!$user) {
            return response()->json(['error' => 'Non authentifié'], 401);
        }

        return response()->json([
            'user' => $user
        ]);
    }

    public function index()
    {
        $apprenants = Apprenant::select('nom', 'prenom', 'email', 'telephone')->get();
        return view('pages.apprenants.index', compact('apprenants'));
    }
}
