<?php

namespace App\Http\Controllers;

use App\Models\Cours;
use App\Models\Categorie;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;

class CoursController extends Controller
{
    /**
     * Afficher la liste des cours.
     */
    public function index()
    {
        $cours = Cours::with('categorie')->get();
        
        $title = 'Supprimer Cours!';
        $text = "Êtes-vous sûr de vouloir supprimer ce cours?";

        Alert::warning($title, $text)
            ->showConfirmButton('Oui, Supprimer!', '#3085d6');

        return view('pages.cours.index', compact('cours'));
    }

    /**
     * Afficher le formulaire de création d'un cours.
     */
    public function create()
    {
        $categories = Categorie::all(); // Récupérer toutes les catégories
        return view('pages.cours.create', compact('categories'));
    }

    /**
     * Enregistrer un nouveau cours.
     */
    public function store(Request $request)
    {
        $user = Auth::guard('apprenants')->user() ?: Auth::guard('web')->user();

        if (!$user || !(method_exists($user, 'hasRole') && ($user->hasRole('Formateur') || $user->hasRole('Administrateur')))) {
            return back()->with('error', 'Seuls les formateurs et administrateurs peuvent créer des cours.');
        }

        $validator = Validator::make($request->all(), [
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'prix' => 'nullable|numeric',
            'image' => 'nullable|file|mimes:jpg,jpeg,png,svg|max:10240', // Validation des types d'image
            'categorie_id' => 'required|exists:categories,id',
            'is_free' => 'required|boolean',
        ]);
    
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
    
        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagePath = $image->store('cours_images', 'public');
        }
    
        $cours = Cours::create([
            'titre' => $request->titre,
            'description' => $request->description,
            'prix' => $request->prix,
            'image' => $imagePath,
            'categorie_id' => $request->categorie_id,
            'is_free' => $request->is_free,
            'is_published' => false,
            'status' => 'pending',
            'user_id' => auth()->id(), // Associer le cours à l'utilisateur connecté
        ]);

        // Notify admin of new course submission
        $admins = User::whereHas('roles', function($query) {
            $query->where('name', 'Administrateur');
        })->get();

        foreach ($admins as $admin) {
            $admin->notify(new \App\Notifications\CourseApprovalNotification($cours));
        }

        return to_route('cours.index')->with('success', 'Cours soumis pour validation. Vous recevrez une confirmation par email.');
    }

    /**
     * Afficher les détails d'un cours.
     */
    public function show(string $id)
    {
        $cours = Cours::with('categorie', 'user')->findOrFail($id);
        return view('pages.cours.show', compact('cours'));
    }

    /**
     * Afficher le formulaire d'édition d'un cours.
     */
    public function edit(string $id)
    {
        $cours = Cours::findOrFail($id);
        $categories = Categorie::all(); // Récupérer toutes les catégories
        return view('pages.cours.edit', compact('cours', 'categories'));
    }

    /**
     * Mettre à jour un cours existant.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'prix' => 'nullable|numeric',
            'image' => 'nullable|file|mimes:jpg,jpeg,png|max:10240',
            'categorie_id' => 'required|exists:categories,id',
            'is_free' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $cours = Cours::findOrFail($id);

        $imagePath = $cours->image;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagePath = $image->store('cours_images', 'public');
        }

        $cours->update([
            'titre' => $request->titre,
            'description' => $request->description,
            'prix' => $request->prix,
            'image' => $imagePath,
            'categorie_id' => $request->categorie_id,
            'is_free' => $request->is_free,
        ]);

        return to_route('cours.index')->with('success', 'Cours mis à jour avec succès');
    }

    /**
     * Publier un cours (seulement si approuvé par admin).
     */
    public function publish(string $id)
    {
        $cours = Cours::findOrFail($id);

        // Vérifier que le cours est approuvé
        if ($cours->status !== 'approved') {
            return back()->with('error', 'Ce cours doit être approuvé par un administrateur avant publication.');
        }

        // Vérifier que l'utilisateur connecté est le propriétaire du cours
        if ($cours->user_id !== auth()->id()) {
            return back()->with('error', 'Vous ne pouvez publier que vos propres cours.');
        }

        $cours->update(['is_published' => true]);

        return to_route('cours.index')->with('success', 'Cours publié avec succès');
    }

    /**
     * Supprimer un cours.
     */
    public function destroy(string $id)
    {
        $cours = Cours::findOrFail($id);
        $cours->delete();
        return to_route('cours.index')->with('success', 'Cours supprimé avec succès');
    }
}