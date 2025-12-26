<?php

namespace App\Http\Controllers;

use App\Models\Historique;
use App\Models\Cours;
use App\Models\Inscription;
use App\Models\QuizResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProgressController extends Controller
{
    /**
     * Obtenir la progression d'un apprenant pour tous ses cours
     */
    public function getUserProgress(Request $request)
    {
        $user = Auth::user();

        $progressStats = Historique::getUserProgressStats($user->id);

        return response()->json([
            'success' => true,
            'data' => $progressStats
        ]);
    }

    /**
     * Obtenir la progression détaillée pour un cours spécifique
     */
    public function getCourseProgress(Request $request, $courseId)
    {
        $user = Auth::user();

        // Vérifier que l'utilisateur est inscrit au cours
        $inscription = Inscription::where('user_id', $user->id)
            ->where('cour_id', $courseId)
            ->where('payment_status', 'completed')
            ->first();

        if (!$inscription) {
            return response()->json([
                'success' => false,
                'message' => 'Vous n\'êtes pas inscrit à ce cours.'
            ], 403);
        }

        $course = Cours::with(['module.lecons', 'categorie'])->find($courseId);
        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => 'Cours non trouvé.'
            ], 404);
        }

        // Calculer la progression globale
        $overallProgress = Historique::calculateCourseProgress($user->id, $courseId);

        // Détails par module
        $modulesProgress = [];
        foreach ($course->module as $module) {
            $moduleLessons = $module->lecons;

            $completedLessons = Historique::where('user_id', $user->id)
                ->where('cour_id', $courseId)
                ->where('activity_type', 'lesson')
                ->where('content_id', $module->id)
                ->where('is_completed', true)
                ->count();

            $totalLessons = $moduleLessons->count();
            $moduleProgress = $totalLessons > 0 ? round(($completedLessons / $totalLessons) * 100) : 0;

            $modulesProgress[] = [
                'module_id' => $module->id,
                'module_title' => $module->titre,
                'total_lessons' => $totalLessons,
                'completed_lessons' => $completedLessons,
                'progress_percentage' => $moduleProgress,
            ];
        }

        // Statistiques des quiz
        $quizStats = QuizResult::where('user_id', $user->id)
            ->where('cour_id', $courseId)
            ->selectRaw('COUNT(*) as total_attempts, AVG(score) as avg_score, MAX(score) as best_score')
            ->first();

        // Historique récent des activités
        $recentActivities = Historique::where('user_id', $user->id)
            ->where('cour_id', $courseId)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($activity) {
                return [
                    'id' => $activity->id,
                    'action' => $activity->action,
                    'activity_type' => $activity->activity_type,
                    'content_type' => $activity->content_type,
                    'score' => $activity->score,
                    'is_completed' => $activity->is_completed,
                    'created_at' => $activity->created_at,
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'course' => [
                    'id' => $course->id,
                    'title' => $course->titre,
                    'category' => $course->categorie->nom ?? 'Non catégorisé',
                    'duration' => $course->duree,
                ],
                'overall_progress' => $overallProgress,
                'modules_progress' => $modulesProgress,
                'quiz_stats' => [
                    'total_attempts' => $quizStats->total_attempts ?? 0,
                    'average_score' => round($quizStats->avg_score ?? 0, 1),
                    'best_score' => $quizStats->best_score ?? 0,
                ],
                'recent_activities' => $recentActivities,
                'enrolled_at' => $inscription->created_at,
            ]
        ]);
    }

    /**
     * Tableau de bord administrateur - Vue d'ensemble des progressions
     */
    public function getAdminProgressOverview(Request $request)
    {
        $filters = $request->only(['course_id', 'category_id', 'user_id']);

        $query = Inscription::with(['user', 'cour.categorie'])
            ->where('payment_status', 'completed');

        // Appliquer les filtres
        if (isset($filters['course_id'])) {
            $query->where('cour_id', $filters['course_id']);
        }

        if (isset($filters['category_id'])) {
            $query->whereHas('cour', function ($q) use ($filters) {
                $q->where('categorie_id', $filters['category_id']);
            });
        }

        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        $inscriptions = $query->get();

        $progressData = [];

        foreach ($inscriptions as $inscription) {
            $progress = Historique::calculateCourseProgress($inscription->user_id, $inscription->cour_id);

            $quizStats = QuizResult::where('user_id', $inscription->user_id)
                ->where('cour_id', $inscription->cour_id)
                ->selectRaw('COUNT(*) as attempts, AVG(score) as avg_score')
                ->first();

            $progressData[] = [
                'user_id' => $inscription->user_id,
                'user_name' => $inscription->user->nom . ' ' . $inscription->user->prenom,
                'user_email' => $inscription->user->email,
                'course_id' => $inscription->cour_id,
                'course_title' => $inscription->cour->titre,
                'category' => $inscription->cour->categorie->nom ?? 'Non catégorisé',
                'progress_percentage' => $progress,
                'quiz_attempts' => $quizStats->attempts ?? 0,
                'quiz_avg_score' => round($quizStats->avg_score ?? 0, 1),
                'enrolled_at' => $inscription->created_at,
                'last_activity' => Historique::where('user_id', $inscription->user_id)
                    ->where('cour_id', $inscription->cour_id)
                    ->max('created_at'),
            ];
        }

        // Statistiques globales
        $globalStats = [
            'total_students' => $inscriptions->unique('user_id')->count(),
            'total_courses' => $inscriptions->unique('cour_id')->count(),
            'avg_progress' => round(collect($progressData)->avg('progress_percentage'), 1),
            'completed_courses' => collect($progressData)->where('progress_percentage', '>=', 100)->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $progressData,
            'stats' => $globalStats,
            'filters' => $filters
        ]);
    }

    /**
     * Statistiques détaillées pour un apprenant spécifique
     */
    public function getUserDetailedStats(Request $request, $userId)
    {
        $user = \App\Models\Apprenant::find($userId);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Utilisateur non trouvé.'
            ], 404);
        }

        $stats = Historique::getUserProgressStats($userId);

        // Statistiques supplémentaires
        $totalActivities = Historique::where('user_id', $userId)->count();
        $completedActivities = Historique::where('user_id', $userId)->where('is_completed', true)->count();
        $totalQuizAttempts = QuizResult::where('user_id', $userId)->count();
        $certificatesEarned = \App\Models\Certificat::where('user_id', $userId)->count();

        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->nom . ' ' . $user->prenom,
                    'email' => $user->email,
                ],
                'courses_progress' => $stats,
                'summary' => [
                    'total_activities' => $totalActivities,
                    'completed_activities' => $completedActivities,
                    'completion_rate' => $totalActivities > 0 ? round(($completedActivities / $totalActivities) * 100, 1) : 0,
                    'total_quiz_attempts' => $totalQuizAttempts,
                    'certificates_earned' => $certificatesEarned,
                ]
            ]
        ]);
    }
}
