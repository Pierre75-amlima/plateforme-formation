<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Cours;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;

class ModuleController extends Controller
{
    /**
     * Afficher le formulaire de création d'un module.
     */
    public function create()
    {
        $cours = Cours::all(); // Récupérer tous les cours
        return view('pages.modules.create', compact('cours'));
    }

    /**
     * Enregistrer plusieurs chapitres pour un cours.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cour_id' => 'required|exists:cours,id',
            'modules' => 'required|array',
            'modules.*.titre' => 'required|string|max:255',
            'modules.*.ordre' => 'required|integer',
        ]);

        foreach ($request->modules as $moduleData) {
            Module::create([
                'titre' => $moduleData['titre'],
                'ordre' => $moduleData['ordre'],
                'cour_id' => $request->cour_id,
            ]);
        }

        return to_route('modules.index')->with('success', 'Modules créés avec succès');
    }

    /**
     * Afficher la liste des modules.
     */
    public function index()
    {
        $modules = Module::with('cour')->get();

        $title = 'Supprimer Module!';
        $text = "Êtes-vous sûr de vouloir supprimer ce module?";

        Alert::warning($title, $text)
            ->showConfirmButton('Oui, Supprimer!', '#3085d6');

        return view('pages.modules.index', compact('modules'));
    }

    /**
     * Afficher le formulaire d'édition d'un module.
     */
    public function edit(string $id)
    {
        $module = Module::findOrFail($id);
        $cours = Cours::all(); // Récupérer toutes les formations
        $existingModules = Module::where('cour_id', $module->cour_id)->orderBy('ordre')->get(); // Récupérer les chapitres existants
        $nextOrder = $existingModules->max('ordre') + 1; // Calculer le prochain ordre
        return view('pages.modules.edit', compact('module', 'cours', 'existingModules', 'nextOrder'));
    }

    /**
     * Mettre à jour un module existant.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'modules' => 'required|array',
            'modules.*.titre' => 'required|string|max:255',
            'modules.*.ordre' => 'required|integer',
        ]);
    
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
    
        // Récupérer le module existant pour obtenir le cour_id
        $module = Module::findOrFail($id);
        $courId = $module->cour_id;
    
        foreach ($request->modules as $moduleData) {
            if (isset($moduleData['id'])) {
                // Mettre à jour un chapitre existant
                $existingModule = Module::findOrFail($moduleData['id']);
                $existingModule->update([
                    'titre' => $moduleData['titre'],
                    'ordre' => $moduleData['ordre'],
                ]);
            } else {
                // Ajouter un nouveau chapitre
                Module::create([
                    'titre' => $moduleData['titre'],
                    'ordre' => $moduleData['ordre'],
                    'cour_id' => $courId, // Utiliser le cour_id du module existant
                ]);
            }
        }
    
        return redirect()->route('modules.index')->with('success', 'Modifications enregistrées avec succès.');
    }

    /**
     * Supprimer un module.
     */
    public function destroy(string $id)
    {
        $module = Module::findOrFail($id);
        $courId = $module->cour_id;
    
        // Supprimer le chapitre
        $module->delete();
    
        // Réorganiser les ordres des chapitres restants
        $remainingModules = Module::where('cour_id', $courId)->orderBy('ordre')->get();
        foreach ($remainingModules as $index => $remainingModule) {
            $remainingModule->update(['ordre' => $index + 1]);
        }
    
        // Ne pas supprimer la formation même si tous les chapitres sont supprimés
        return redirect()->route('modules.index')->with('success', 'Chapitre supprimé avec succès.');
    }
}