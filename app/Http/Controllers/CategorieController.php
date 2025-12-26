<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use RealRashid\SweetAlert\Facades\Alert;

class CategorieController extends Controller
{
    /**
     * Afficher la liste des catégories.
     */
    public function index()
    {
        $categories = Categorie::all();

        $title = 'Supprimer Catégorie!';
        $text = "Êtes-vous sûr de vouloir supprimer cette catégorie?";

        Alert::warning($title, $text)
            ->showConfirmButton('Oui, Supprimer!', '#3085d6');

        return view('pages.categories.index', compact('categories'));
    }

    /**
     * Afficher le formulaire de création d'une catégorie.
     */
    public function create()
    {
        return view('pages.categories.create');
    }

    /**
     * Enregistrer une nouvelle catégorie.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255|unique:categories,nom',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        Categorie::create([
            'nom' => $request->nom,
        ]);

        return to_route('categories.index')->with('success', 'Catégorie créée avec succès');
    }

    /**
     * Afficher une catégorie spécifique.
     */
    public function show(string $id)
    {
        $categorie = Categorie::findOrFail($id);
        return view('pages.categories.show', compact('categorie'));
    }

    /**
     * Afficher le formulaire d'édition d'une catégorie.
     */
    public function edit(string $id)
    {
        $categorie = Categorie::findOrFail($id);
        return view('pages.categories.edit', compact('categorie'));
    }

    /**
     * Mettre à jour une catégorie existante.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255|unique:categories,nom,' . $id,
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $categorie = Categorie::findOrFail($id);

        $categorie->update([
            'nom' => $request->nom,
        ]);

        return to_route('categories.index')->with('success', 'Catégorie mise à jour avec succès');
    }

    /**
     * Supprimer une catégorie.
     */
    public function destroy(string $id)
    {
        $categorie = Categorie::findOrFail($id);
        $categorie->delete();
        return to_route('categories.index')->with('success', 'Catégorie supprimée avec succès');
    }
} 