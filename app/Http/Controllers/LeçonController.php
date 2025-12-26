<?php

namespace App\Http\Controllers;

use App\Models\Leçon;
use App\Models\Module;
use App\Models\Cours;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;

class LeçonController extends Controller
{
    /**
     * Afficher la liste des leçons document sous forme imbriquée (cours > modules > leçons).
     */
    public function index()
    {
        // On charge tous les cours avec leurs modules et les leçons document associées
        $cours = Cours::with(['module.lecons' => function($q) {
            $q->where('contenu', 'document');
        }])->get();

        $title = 'Supprimer Leçon Document!';
        $text = "Êtes-vous sûr de vouloir supprimer cette leçon document?";
        Alert::warning($title, $text)
            ->showConfirmButton('Oui, Supprimer!', '#3085d6');


        return view('pages.leçons.documents.index', compact('cours'));
    }

    /**
     * Marquer une leçon vidéo comme vue (pour l'historique)
     */
    public function markVideoViewed(Request $request, $leconId)
    {
        $user = auth()->user();
        $lecon = Leçon::findOrFail($leconId);

        // Vérifier que l'utilisateur est inscrit au cours
        $isEnrolled = \App\Models\Inscription::where('user_id', $user->id)
            ->where('cour_id', $lecon->cour_id)
            ->exists();

        if (!$isEnrolled) {
            return response()->json(['message' => 'Vous devez être inscrit à ce cours'], 403);
        }

        // Journaliser l'activité
        \App\Models\Historique::create([
            'user_id' => $user->id,
            'cour_id' => $lecon->cour_id,
            'action' => 'video_viewed',
            'detail' => 'Vidéo visionnée: ' . $lecon->titre,
            'activity_type' => 'lesson',
            'content_id' => $lecon->id,
            'content_type' => 'video',
            'duration' => $request->duration ?? null,
            'metadata' => json_encode([
                'quality' => $request->quality ?? 'HD',
                'completion_percentage' => $request->completion_percentage ?? 100,
                'watch_time' => $request->watch_time ?? null,
            ]),
            'is_completed' => true,
            'progress_percentage' => 100,
            'completed_at' => now(),
        ]);

        return response()->json(['message' => 'Vidéo marquée comme vue']);
    }

    /**
     * Télécharger un document et journaliser l'activité
     */
    public function downloadDocument($leconId)
    {
        $user = auth()->user();
        $lecon = Leçon::findOrFail($leconId);

        // Vérifier que l'utilisateur est inscrit au cours
        $isEnrolled = \App\Models\Inscription::where('user_id', $user->id)
            ->where('cour_id', $lecon->cour_id)
            ->exists();

        if (!$isEnrolled) {
            return response()->json(['message' => 'Vous devez être inscrit à ce cours'], 403);
        }

        // Vérifier que c'est bien un document
        if ($lecon->contenu !== 'document') {
            return response()->json(['message' => 'Cette leçon n\'est pas un document'], 400);
        }

        // Journaliser l'activité
        \App\Models\Historique::create([
            'user_id' => $user->id,
            'cour_id' => $lecon->cour_id,
            'action' => 'document_downloaded',
            'detail' => 'Document téléchargé: ' . $lecon->titre,
            'activity_type' => 'lesson',
            'content_id' => $lecon->id,
            'content_type' => 'document',
            'metadata' => json_encode([
                'file_size' => $lecon->document_url ? filesize(storage_path('app/public/' . $lecon->document_url)) : null,
                'file_type' => pathinfo($lecon->document_url, PATHINFO_EXTENSION),
            ]),
            'is_completed' => true,
            'progress_percentage' => 100,
            'completed_at' => now(),
        ]);

        // Retourner l'URL de téléchargement
        return response()->json([
            'download_url' => asset('storage/' . $lecon->document_url),
            'message' => 'Document marqué comme téléchargé'
        ]);
    }

    /**
     * Marquer la participation à une session live
     */
    public function attendLiveSession(Request $request, $leconId)
    {
        $user = auth()->user();
        $lecon = Leçon::findOrFail($leconId);

        // Vérifier que l'utilisateur est inscrit au cours
        $isEnrolled = \App\Models\Inscription::where('user_id', $user->id)
            ->where('cour_id', $lecon->cour_id)
            ->exists();

        if (!$isEnrolled) {
            return response()->json(['message' => 'Vous devez être inscrit à ce cours'], 403);
        }

        // Vérifier que c'est bien une session live
        if ($lecon->contenu !== 'live') {
            return response()->json(['message' => 'Cette leçon n\'est pas une session live'], 400);
        }

        // Journaliser l'activité
        \App\Models\Historique::create([
            'user_id' => $user->id,
            'cour_id' => $lecon->cour_id,
            'action' => 'live_session_attended',
            'detail' => 'Session live suivie: ' . $lecon->titre,
            'activity_type' => 'lesson',
            'content_id' => $lecon->id,
            'content_type' => 'live',
            'duration' => $request->duration ?? null,
            'metadata' => json_encode([
                'join_time' => $request->join_time ?? now(),
                'leave_time' => $request->leave_time ?? now(),
                'participation_level' => $request->participation_level ?? 'active',
                'session_quality' => $request->session_quality ?? 'good',
            ]),
            'is_completed' => true,
            'progress_percentage' => 100,
            'completed_at' => now(),
        ]);

        return response()->json(['message' => 'Participation à la session live enregistrée']);
    }

    /**
     * Afficher le formulaire de création d'une leçon document.
     */
    public function create()
    {
        // Récupérer tous les modules et cours pour le formulaire de création
        $modules = Module::all();
        $cours = Cours::all();
        return view('pages.leçons.documents.create', compact('modules', 'cours'));
    }

    /**
     * Enregistrer une nouvelle leçon document.
     */
public function store(Request $request)
{
    $request->validate([
        'cour_id' => 'required|exists:cours,id',
        'lecons' => 'required|array|min:1',
        'lecons.*.module_id' => 'required|exists:modules,id',
        'lecons.*.titre' => 'required|string|max:255',
        'lecons.*.document_url' => 'required|file|mimes:pdf,doc,docx,txt|max:10240',
    ]);

    foreach ($request->lecons as $leconData) {
        $file = $leconData['document_url'];
        $filename = $file->getClientOriginalName();
        $documentPath = $file->storeAs('documents_lecons', $filename, 'public');
        \App\Models\Leçon::create([
            'titre' => $leconData['titre'],
            'contenu' => 'document',
            'document_url' => $documentPath,
            'module_id' => $leconData['module_id'],
            'cour_id' => $request->cour_id,
            'is_published' => false,
            'user_id' => auth()->id(),
        ]);
    }

    return redirect()->route('leçons.documents.index')->with('success', 'Leçons documents créées avec succès.');
}

    /**
     * Afficher le formulaire d'édition d'une leçon document.
     */
public function edit($id)
{
    $lecon = Leçon::findOrFail($id);
    $cours = Cours::all();
    $modules = Module::all();

    // Récupère le module associé à la leçon
    $module = $lecon->module;

    return view('pages.leçons.documents.edit', compact('lecon', 'cours', 'modules', 'module'));
}

    /**
     * Mettre à jour une leçon document.
     */
public function update(Request $request, $id)
{
    // Mettre à jour la leçon principale (celle sélectionnée)
    $lecon = Leçon::findOrFail($id);

    // Validation
    $request->validate([
        'cour_id' => 'required|exists:cours,id',
        'lecons' => 'array',
        'lecons.*.id' => 'exists:leçons,id',
        'lecons.*.titre' => 'required|string|max:255',
        'lecons.*.document_url' => 'nullable|file|mimes:pdf,doc,docx,txt|max:10240',
        'new_lecons' => 'array',
        'new_lecons.*.titre' => 'required|string|max:255',
        'new_lecons.*.document_url' => 'required|file|mimes:pdf,doc,docx,txt|max:10240',
    ]);

    // Mise à jour des leçons existantes
    if ($request->has('lecons')) {
        foreach ($request->lecons as $leconData) {
            $existingLecon = Leçon::findOrFail($leconData['id']);
            $documentPath = $existingLecon->document_url;
            if (isset($leconData['document_url'])) {
                $file = $leconData['document_url'];
                $filename = $file->getClientOriginalName();
                $documentPath = $file->storeAs('documents_lecons', $filename, 'public');
            }
            $existingLecon->update([
                'titre' => $leconData['titre'],
                'document_url' => $documentPath,
                'cour_id' => $request->cour_id,
            ]);
        }
    }

    // Ajout des nouvelles leçons
    if ($request->has('new_lecons')) {
        foreach ($request->new_lecons as $newLecon) {
            $file = $newLecon['document_url'];
            $filename = $file->getClientOriginalName();
            $documentPath = $file->storeAs('documents_lecons', $filename, 'public');
            Leçon::create([
                'titre' => $newLecon['titre'],
                'contenu' => 'document',
                'document_url' => $documentPath,
                'module_id' => $lecon->module_id,
                'cour_id' => $request->cour_id,
            ]);
        }
    }

    return redirect()->route('leçons.documents.index')->with('success', 'Leçons modifiées avec succès.');
}

    /**
     * Supprimer une leçon document.
     */
    public function destroy($id)
    {
        $lecon = Leçon::findOrFail($id);
        $lecon->delete();
        return redirect()->route('leçons.documents.index')->with('success', 'Leçon document supprimée avec succès.');
    }
    /**
    * Afficher la liste des leçons vidéos.
    */
    public function indexVideos()
    {
        $cours = Cours::with(['module.lecons' => function($q) {
            $q->where('contenu', 'video');
        }])->get();

        return view('pages.leçons.videos.index', compact('cours'));
    }

    /**
    * Afficher le formulaire de création de leçons vidéos.
    */
    public function createVideos()
    {
        $modules = Module::all();
        $cours = Cours::all();
        return view('pages.leçons.videos.create', compact('modules', 'cours'));
    }

    /**
    * Enregistrer de nouvelles leçons vidéos.
    */
public function storeVideos(Request $request)
{
    $request->validate([
        'cour_id' => 'required|exists:cours,id',
        'lecons' => 'required|array|min:1',
        'lecons.*.module_id' => 'required|exists:modules,id',
        'lecons.*.titre' => 'required|string|max:255',
        'lecons.*.video_file' => 'nullable|file|mimes:mp4,avi,mov,webm|max:51200',
        'lecons.*.video_link' => 'nullable|url',
        'lecons.*.duree' => 'required|array',
        'lecons.*.duree.h' => 'required|numeric|min:0|max:99',
        'lecons.*.duree.min' => 'required|numeric|min:0|max:59',
        'lecons.*.duree.s' => 'required|numeric|min:0|max:59',
    ]);

    foreach ($request->lecons as $leconData) {
        // Gestion du fichier ou du lien
        $videoPath = null;
        if (!empty($leconData['video_file'])) {
            $file = $leconData['video_file'];
            $filename = $file->getClientOriginalName();
            $videoPath = $file->storeAs('videos_lecons', $filename, 'public');
        } elseif (!empty($leconData['video_link'])) {
            $videoPath = $leconData['video_link'];
        }

        // Formatage de la durée
        $duree = str_pad($leconData['duree']['h'], 2, '0', STR_PAD_LEFT) . 'h'
               . str_pad($leconData['duree']['min'], 2, '0', STR_PAD_LEFT) . 'min'
               . str_pad($leconData['duree']['s'], 2, '0', STR_PAD_LEFT) . 's';

        Leçon::create([
            'titre' => $leconData['titre'],
            'contenu' => 'video',
            'video_url' => $videoPath,
            'duree' => $duree,
            'module_id' => $leconData['module_id'],
            'cour_id' => $request->cour_id,
            'is_published' => false,
            'user_id' => auth()->id(),
        ]);
    }

    return redirect()->route('leçons.videos.index')->with('success', 'Leçons vidéos créées avec succès.');
}

    /**
    * Afficher le formulaire d'édition d'une leçon vidéo.
    */
    public function editVideo($id)
    {
        $lecon = Leçon::findOrFail($id);
        $cours = Cours::all();
        $modules = Module::all();
        $module = $lecon->module;

        return view('pages.leçons.videos.edit', compact('lecon', 'cours', 'modules', 'module'));
    }

    /**
    * Mettre à jour une leçon vidéo.
    */
public function updateVideo(Request $request, $id)
{
    $lecon = Leçon::findOrFail($id);

    $request->validate([
        'cour_id' => 'required|exists:cours,id',
        'lecons' => 'array',
        'lecons.*.id' => 'exists:leçons,id',
        'lecons.*.titre' => 'required|string|max:255',
        'lecons.*.video_file' => 'nullable|file|mimes:mp4,avi,mov,webm|max:51200',
        'lecons.*.video_link' => 'nullable|url',
        'lecons.*.duree' => 'required|array',
        'lecons.*.duree.h' => 'required|numeric|min:0|max:99',
        'lecons.*.duree.min' => 'required|numeric|min:0|max:59',
        'lecons.*.duree.s' => 'required|numeric|min:0|max:59',
        'new_lecons' => 'array',
        'new_lecons.*.titre' => 'required|string|max:255',
        'new_lecons.*.video_file' => 'nullable|file|mimes:mp4,avi,mov,webm|max:51200',
        'new_lecons.*.video_link' => 'nullable|url',
        'new_lecons.*.duree' => 'required|array',
        'new_lecons.*.duree.h' => 'required|numeric|min:0|max:99',
        'new_lecons.*.duree.min' => 'required|numeric|min:0|max:59',
        'new_lecons.*.duree.s' => 'required|numeric|min:0|max:59',
    ]);

    // Mise à jour des leçons existantes
    if ($request->has('lecons')) {
        foreach ($request->lecons as $leconData) {
            $existingLecon = Leçon::findOrFail($leconData['id']);
            $videoPath = $existingLecon->video_url;
            if (!empty($leconData['video_file'])) {
                $file = $leconData['video_file'];
                $filename = $file->getClientOriginalName();
                $videoPath = $file->storeAs('videos_lecons', $filename, 'public');
            } elseif (!empty($leconData['video_link'])) {
                $videoPath = $leconData['video_link'];
            }
            $duree = str_pad($leconData['duree']['h'], 2, '0', STR_PAD_LEFT) . 'h'
                   . str_pad($leconData['duree']['min'], 2, '0', STR_PAD_LEFT) . 'min'
                   . str_pad($leconData['duree']['s'], 2, '0', STR_PAD_LEFT) . 's';

            $existingLecon->update([
                'titre' => $leconData['titre'],
                'video_url' => $videoPath,
                'duree' => $duree,
                'cour_id' => $request->cour_id,
            ]);
        }
    }

    // Ajout des nouvelles leçons
    if ($request->has('new_lecons')) {
        foreach ($request->new_lecons as $newLecon) {
            $videoPath = null;
            if (!empty($newLecon['video_file'])) {
                $file = $newLecon['video_file'];
                $filename = $file->getClientOriginalName();
                $videoPath = $file->storeAs('videos_lecons', $filename, 'public');
            } elseif (!empty($newLecon['video_link'])) {
                $videoPath = $newLecon['video_link'];
            }
            $duree = str_pad($newLecon['duree']['h'], 2, '0', STR_PAD_LEFT) . 'h'
                   . str_pad($newLecon['duree']['min'], 2, '0', STR_PAD_LEFT) . 'min'
                   . str_pad($newLecon['duree']['s'], 2, '0', STR_PAD_LEFT) . 's';

            Leçon::create([
                'titre' => $newLecon['titre'],
                'contenu' => 'video',
                'video_url' => $videoPath,
                'duree' => $duree,
                'module_id' => $lecon->module_id,
                'cour_id' => $request->cour_id,
            ]);
        }
    }

    return redirect()->route('leçons.videos.index')->with('success', 'Leçons vidéos modifiées avec succès.');
}

    /**
    * Supprimer une leçon vidéo.
    */
    public function destroyVideo($id)
    {
        $lecon = Leçon::findOrFail($id);
        $lecon->delete();
        return redirect()->route('leçons.videos.index')->with('success', 'Leçon vidéo supprimée avec succès.');
    }

/**
 * Générer un lien live unique.
 */
protected function generateLiveLink()
{
    // Exemple de génération d'un lien live unique (à adapter selon ton système réel)
    return 'https://live.agrivision.com/session/' . uniqid();
}

/**
 * Afficher la liste des leçons lives.
 */
public function indexLives()
{
    $lecons = \App\Models\Leçon::where('contenu', 'live')->get();
    return view('pages.leçons.lives.index', compact('lecons'));
}

/**
 * Afficher le formulaire de création d'une leçon live.
 */
public function createLive()
{
    return view('pages.leçons.lives.create');
}

/**
 * Enregistrer une nouvelle leçon live.
 */
public function storeLive(Request $request)
{

    $request->validate([
        'titre' => 'required|string|max:255',
        'description' => 'nullable|string|max:1000',
        'live_link' => 'required|url',
        'start_time' => 'required|date', // Ajouté ici
        'end_time' => 'nullable|date|after:start_time', // Ajouté ici
    ]);

    \App\Models\Leçon::create([
        'titre' => $request->titre,
        'description' => $request->description,
        'contenu' => 'live',
        'live_link' => $request->live_link,
        'start_time' => $request->start_time, // Ajouté ici
        'end_time' => $request->end_time, // Ajouté ici
        'is_publie' => false,
        'is_published' => false,
        'user_id' => auth()->id(), // <-- Ajoute cette ligne

    ]);

    return redirect()->route('leçons.lives.index')->with('success', 'Leçon live créée avec succès.');
}

public function publishLive($id)
{
    $lecon = \App\Models\Leçon::where('contenu', 'live')->findOrFail($id);
    $lecon->update(['is_publie' => true]);
    return redirect()->route('leçons.lives.index')->with('success', 'Leçon live publiée avec succès.');
}

public function publishDocument($id)
{
    $lecon = \App\Models\Leçon::where('contenu', 'document')->findOrFail($id);
    $lecon->update(['is_published' => true]);
    return redirect()->route('leçons.documents.index')->with('success', 'Leçon document publiée avec succès.');
}

public function publishVideo($id)
{
    $lecon = \App\Models\Leçon::where('contenu', 'video')->findOrFail($id);
    $lecon->update(['is_published' => true]);
    return redirect()->route('leçons.videos.index')->with('success', 'Leçon vidéo publiée avec succès.');
}

/**
 * Afficher la liste des leçons lives pour le front-end.
 */
public function frontLives()
{
    $lives = Leçon::with(['user'])
        ->where('contenu', 'live')
        ->where('is_publie', true)
        ->get()
        ->map(function($live) {
            return [
                'id' => $live->id,
                'title' => $live->titre,
                'description' => $live->description,
                'link' => $live->live_link,
                'start_time' => $live->start_time,
                'end_time' => $live->end_time,
                'user' => $live->user ? [
                    'nom' => $live->user->nom,
                    'prenom' => $live->user->prenom,
                    'photo_url' => $live->user->photo_url,
                    'domaine_formation' => $live->user->domaine_formation,
                ] : null,
            ];
        });

    return inertia('LivePage', [
        'lives' => $lives,
    ]);
}

/**
 * Supprimer une leçon live.
 */
public function destroyLive($id)
{
    $lecon = \App\Models\Leçon::where('contenu', 'live')->findOrFail($id);
    $lecon->delete();
    return redirect()->route('leçons.lives.index')->with('success', 'Leçon live supprimée avec succès.');
}
}