<?php

namespace App\Http\Controllers;

use App\Models\Historique;
use App\Models\Cours;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class HistoriqueController extends Controller
{
    /**
     * Afficher l'historique de l'utilisateur connecté
     */
    public function index(Request $request)
    {
        $user = Auth::guard('apprenants')->user() ?: Auth::guard('web')->user();
        $period = $request->get('period', 'all'); // all, 7days, 30days, 3months

        $query = Historique::with(['cour', 'cour.categorie'])
            ->where('user_id', $user->id);

        // Filtrage par période
        switch ($period) {
            case '7days':
                $query->where('created_at', '>=', now()->subDays(7));
                break;
            case '30days':
                $query->where('created_at', '>=', now()->subDays(30));
                break;
            case '3months':
                $query->where('created_at', '>=', now()->subMonths(3));
                break;
        }

        $allHistoriques = $query->orderBy('created_at', 'desc')->get();

        // Grouper par cour_id et prendre le dernier historique par cours
        $historiquesGrouped = $allHistoriques->groupBy('cour_id')->map(function ($group) {
            return $group->first(); // Le plus récent (orderBy desc)
        });

        // Enrichir chaque historique unique avec statut et progression
        $historiques = $historiquesGrouped->map(function ($historique) use ($user, $allHistoriques) {
            // Récupérer tous les historiques pour ce cours pour calculer le statut et la progression
            $courseHistoriques = $allHistoriques->where('cour_id', $historique->cour_id);

            // Déterminer le statut
            if ($courseHistoriques->where('action', 'completed')->count() > 0) {
                $historique->status = 'completed';
                $historique->progress = 100;
            } elseif ($courseHistoriques->where('action', 'certificate_obtained')->count() > 0) {
                $historique->status = 'completed';
                $historique->progress = 100;
            } else {
                $historique->status = 'in-progress';
                // Calculer la progression basée sur les actions
                $totalActions = $courseHistoriques->count();
                $completedActions = $courseHistoriques->whereIn('action', ['video_viewed', 'document_downloaded', 'quiz_completed', 'live_session_attended'])->count();
                $historique->progress = $totalActions > 0 ? min(95, round(($completedActions / $totalActions) * 100)) : 0;
            }

            // Récupérer l'inscription pour les dates
            $inscription = \App\Models\Inscription::where('user_id', $user->id)
                ->where('cour_id', $historique->cour_id)
                ->first();

            $historique->formation_start_date = $inscription ? $inscription->date_inscription : null;
            $historique->formation_end_date = $inscription ? $inscription->date_completion : null;

            // Ajouter certificat si obtenu
            if ($historique->status === 'completed') {
                $certificat = \App\Models\Certificat::where('user_id', $user->id)
                    ->where('cour_id', $historique->cour_id)
                    ->first();
                $historique->certificat = $certificat;
            }

            return $historique;
        });

        // Grouper par périodes pour affichage chronologique
        $groupedHistoriques = $this->groupHistoriquesByPeriod($historiques);

        // Calculer les statistiques enrichies basées sur les cours uniques
        $stats = [
            'totalCourses' => $historiques->count(),
            'completedCourses' => $historiques->where('status', 'completed')->count(),
            'totalHours' => $historiques->sum(function ($h) {
                return $h->cour ? $h->cour->duree : 0;
            }),
            'certificates' => $historiques->where('status', 'completed')->filter(function ($h) {
                return $h->certificat;
            })->count(),
            'videosViewed' => $allHistoriques->where('action', 'video_viewed')->count(),
            'documentsDownloaded' => $allHistoriques->where('action', 'document_downloaded')->count(),
            'quizzesCompleted' => $allHistoriques->where('action', 'quiz_completed')->count(),
            'liveSessionsAttended' => $allHistoriques->where('action', 'live_session_attended')->count(),
        ];

        return response()->json([
            'historiques' => $historiques->values(), // Réindexer
            'groupedHistoriques' => $groupedHistoriques,
            'stats' => $stats,
            'period' => $period
        ]);
    }

    /**
     * Enregistrer une action dans l'historique
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cour_id' => 'required|exists:cours,id',
            'action' => 'required|in:viewed,started,completed,course_enrolled,video_viewed,document_downloaded,live_session_attended,quiz_completed,certificate_obtained',
            'detail' => 'nullable|string',
            'progress' => 'nullable|integer|min:0|max:100',
            'activity_type' => 'nullable|string',
            'content_id' => 'nullable|integer',
            'content_type' => 'nullable|string',
            'score' => 'nullable|integer|min:0|max:100',
            'duration' => 'nullable|integer|min:0',
            'metadata' => 'nullable|array'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Données invalides',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::guard('apprenants')->user() ?: Auth::guard('web')->user();

        // Vérifier que l'utilisateur est inscrit au cours (sauf pour les inscriptions)
        if ($request->action !== 'course_enrolled') {
            $isEnrolled = \App\Models\Inscription::where('user_id', $user->id)
                ->where('cour_id', $request->cour_id)
                ->exists();

            if (!$isEnrolled) {
                return response()->json([
                    'message' => 'Vous devez être inscrit à ce cours'
                ], 403);
            }
        }

        // Créer une nouvelle entrée d'historique (pas de duplication pour les actions détaillées)
        $historique = Historique::create([
            'user_id' => $user->id,
            'cour_id' => $request->cour_id,
            'action' => $request->action,
            'detail' => $request->detail,
            'activity_type' => $request->activity_type,
            'content_id' => $request->content_id,
            'content_type' => $request->content_type,
            'score' => $request->score,
            'duration' => $request->duration,
            'metadata' => $request->metadata ? json_encode($request->metadata) : null,
            'date_cours_finalise' => $request->action === 'completed' ? now() : null,
        ]);

        return response()->json([
            'message' => 'Action enregistrée dans l\'historique',
            'historique' => $historique->load('cour')
        ], 201);
    }

    /**
     * Marquer un cours comme favori
     */
    public function toggleBookmark(Request $request, $courId)
    {
        $validator = Validator::make(['cour_id' => $courId], [
            'cour_id' => 'required|exists:cours,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Cours invalide'
            ], 422);
        }

        $user = Auth::guard('apprenants')->user() ?: Auth::guard('web')->user();

        $historique = Historique::where('user_id', $user->id)
            ->where('cour_id', $courId)
            ->first();

        if (!$historique) {
            return response()->json([
                'message' => 'Aucun historique trouvé pour ce cours'
            ], 404);
        }

        // Toggle du favori (on utilise le champ metadata pour stocker cette info)
        $metadata = json_decode($historique->metadata, true) ?? [];
        $metadata['bookmarked'] = !($metadata['bookmarked'] ?? false);

        $historique->update([
            'metadata' => json_encode($metadata)
        ]);

        return response()->json([
            'message' => 'Favori mis à jour',
            'bookmarked' => $metadata['bookmarked']
        ]);
    }

    /**
     * Supprimer une entrée d'historique
     */
    public function destroy($id)
    {
        $user = Auth::guard('apprenants')->user() ?: Auth::guard('web')->user();

        $historique = Historique::where('user_id', $user->id)
            ->findOrFail($id);

        $historique->delete();

        return response()->json([
            'message' => 'Entrée supprimée avec succès'
        ]);
    }

    /**
     * Obtenir les statistiques détaillées
     */
    public function stats()
    {
        $user = Auth::guard('apprenants')->user() ?: Auth::guard('web')->user();

        $historiques = Historique::where('user_id', $user->id)->get();

        $stats = [
            'total_views' => $historiques->where('action', 'viewed')->count(),
            'total_started' => $historiques->where('action', 'started')->count(),
            'total_completed' => $historiques->where('action', 'completed')->count(),
            'unique_courses' => $historiques->unique('cour_id')->count(),
            'bookmarked_courses' => $historiques->filter(function ($h) {
                $metadata = json_decode($h->metadata, true);
                return $metadata['bookmarked'] ?? false;
            })->count(),
            'completion_rate' => $historiques->unique('cour_id')->count() > 0
                ? round(($historiques->where('action', 'completed')->unique('cour_id')->count() / $historiques->unique('cour_id')->count()) * 100, 2)
                : 0
        ];

        return response()->json($stats);
    }

    /**
     * Afficher l'historique d'un apprenant pour les administrateurs
     */
    public function adminShowUserHistory($userId)
    {
        // Vérifier que l'utilisateur est admin
        if (!Auth::user() || Auth::user()->formateur_status !== 'admin') {
            return response()->json(['message' => 'Accès non autorisé'], 403);
        }

        $historiques = Historique::with(['cour', 'cour.categorie', 'user'])
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        // Enrichir les données avec dates de formation et certificats
        $historiques->transform(function ($historique) use ($userId) {
            // Récupérer l'inscription pour les dates
            $inscription = \App\Models\Inscription::where('user_id', $userId)
                ->where('cour_id', $historique->cour_id)
                ->first();

            $historique->formation_start_date = $inscription ? $inscription->date_inscription : null;
            $historique->formation_end_date = $inscription ? $inscription->date_completion : null;

            // Ajouter certificat si obtenu
            if ($historique->action === 'certificate_obtained') {
                $certificat = \App\Models\Certificat::where('user_id', $userId)
                    ->where('cour_id', $historique->cour_id)
                    ->first();
                $historique->certificat = $certificat;
            }

            return $historique;
        });

        // Grouper par périodes pour affichage chronologique
        $groupedHistoriques = $this->groupHistoriquesByPeriod($historiques);

        // Calculer les statistiques
        $stats = [
            'totalCourses' => $historiques->unique('cour_id')->count(),
            'completedCourses' => $historiques->where('action', 'completed')->unique('cour_id')->count(),
            'totalHours' => $historiques->sum(function ($h) {
                return $h->cour ? $h->cour->duree : 0;
            }),
            'certificates' => $historiques->where('action', 'certificate_obtained')->count(),
            'videosViewed' => $historiques->where('action', 'video_viewed')->count(),
            'documentsDownloaded' => $historiques->where('action', 'document_downloaded')->count(),
            'quizzesCompleted' => $historiques->where('action', 'quiz_completed')->count(),
            'liveSessionsAttended' => $historiques->where('action', 'live_session_attended')->count(),
        ];

        return response()->json([
            'historiques' => $historiques,
            'groupedHistoriques' => $groupedHistoriques,
            'stats' => $stats,
            'user' => $historiques->first()?->user
        ]);
    }

    /**
     * Méthode utilitaire pour grouper les historiques par période
     */
    private function groupHistoriquesByPeriod($historiques)
    {
        $grouped = [
            'today' => [],
            'yesterday' => [],
            'this_week' => [],
            'this_month' => [],
            'older' => []
        ];

        $now = now();
        $today = $now->toDateString();
        $yesterday = $now->copy()->subDay()->toDateString();
        $weekStart = $now->copy()->startOfWeek()->toDateString();
        $monthStart = $now->copy()->startOfMonth()->toDateString();

        foreach ($historiques as $historique) {
            $date = $historique->created_at->toDateString();

            if ($date === $today) {
                $grouped['today'][] = $historique;
            } elseif ($date === $yesterday) {
                $grouped['yesterday'][] = $historique;
            } elseif ($date >= $weekStart) {
                $grouped['this_week'][] = $historique;
            } elseif ($date >= $monthStart) {
                $grouped['this_month'][] = $historique;
            } else {
                $grouped['older'][] = $historique;
            }
        }

        return $grouped;
    }

    /**
     * Enrichir les historiques avec les dates de formation
     */
    private function enrichHistoriquesWithDates($historiques, $userId)
    {
        return $historiques->transform(function ($historique) use ($userId) {
            // Récupérer l'inscription pour les dates
            $inscription = \App\Models\Inscription::where('user_id', $userId)
                ->where('cour_id', $historique->cour_id)
                ->first();

            $historique->formation_start_date = $inscription ? $inscription->date_inscription : null;
            $historique->formation_end_date = $inscription ? $inscription->date_completion : null;

            // Calculer la durée de formation
            if ($historique->formation_start_date && $historique->formation_end_date) {
                $historique->formation_duration_days = $historique->formation_start_date->diffInDays($historique->formation_end_date);
            }

            // Ajouter certificat si obtenu
            if ($historique->action === 'certificate_obtained') {
                $certificat = \App\Models\Certificat::where('user_id', $userId)
                    ->where('cour_id', $historique->cour_id)
                    ->first();
                $historique->certificat = $certificat;
            }

            return $historique;
        });
    }

    /**
     * Calculer les statistiques détaillées
     */
    private function calculateDetailedStats($historiques, $userId)
    {
        $stats = [
            'totalCourses' => $historiques->unique('cour_id')->count(),
            'completedCourses' => $historiques->where('action', 'completed')->unique('cour_id')->count(),
            'totalHours' => $historiques->sum(function ($h) {
                return $h->cour ? $h->cour->duree : 0;
            }),
            'certificates' => $historiques->where('action', 'certificate_obtained')->count(),
            'videosViewed' => $historiques->where('action', 'video_viewed')->count(),
            'documentsDownloaded' => $historiques->where('action', 'document_downloaded')->count(),
            'quizzesCompleted' => $historiques->where('action', 'quiz_completed')->count(),
            'liveSessionsAttended' => $historiques->where('action', 'live_session_attended')->count(),
            'averageFormationDuration' => 0,
            'completionRate' => 0,
            'mostActiveDay' => null,
            'favoriteCategory' => null,
        ];

        // Calculer la durée moyenne des formations
        $completedFormations = $historiques->where('action', 'completed')->filter(function ($h) {
            return $h->formation_duration_days > 0;
        });
        if ($completedFormations->count() > 0) {
            $stats['averageFormationDuration'] = round($completedFormations->avg('formation_duration_days'), 1);
        }

        // Taux de completion
        if ($stats['totalCourses'] > 0) {
            $stats['completionRate'] = round(($stats['completedCourses'] / $stats['totalCourses']) * 100, 1);
        }

        // Jour le plus actif
        $dayStats = $historiques->groupBy(function ($h) {
            return $h->created_at->format('l'); // Nom du jour
        })->map->count()->sortDesc();
        $stats['mostActiveDay'] = $dayStats->keys()->first();

        // Catégorie favorite
        $categoryStats = $historiques->filter(function ($h) {
            return $h->cour && $h->cour->categorie;
        })->groupBy(function ($h) {
            return $h->cour->categorie->nom;
        })->map->count()->sortDesc();
        $stats['favoriteCategory'] = $categoryStats->keys()->first();

        return $stats;
    }
}
