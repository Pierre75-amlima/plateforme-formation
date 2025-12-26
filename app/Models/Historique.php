<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Historique extends Model
{
    use HasFactory;

    protected $fillable = [
        'date_cours_finalise',
        'action',
        'detail',
        'cour_id',
        'user_id',
        'activity_type',
        'content_id',
        'content_type',
        'score',
        'duration',
        'metadata',
        'is_completed',
        'progress_percentage',
        'completed_at',
    ];

    protected $casts = [
        'date_cours_finalise' => 'datetime',
        'metadata' => 'array',
        'is_completed' => 'boolean',
        'completed_at' => 'datetime',
    ];

    /**
     * Relation avec le cours associé.
     */
    public function cour()
    {
        return $this->belongsTo('App\Models\Cours');
    }

    /**
     * Relation avec l'apprenant (utilisateur).
     */
    public function apprenant()
    {
        return $this->belongsTo('App\Models\Apprenant', 'user_id');
    }

    /**
     * Calculer le pourcentage de progression pour un cours
     */
    public static function calculateCourseProgress($userId, $courseId)
    {
        $course = \App\Models\Cours::with('module.lecons')->find($courseId);
        if (!$course) return 0;

        // Compter le nombre total d'éléments dans le cours
        $totalLessons = 0;
        $totalQuizzes = 0;

        foreach ($course->module as $module) {
            $totalLessons += $module->lecons->count();
        }

        $totalQuizzes = \App\Models\Quiz::where('cour_id', $courseId)->where('is_active', true)->count();

        $totalItems = $totalLessons + $totalQuizzes;
        if ($totalItems === 0) return 0;

        // Compter les éléments complétés
        $completedLessons = self::where('user_id', $userId)
            ->where('cour_id', $courseId)
            ->where('activity_type', 'lesson')
            ->where('is_completed', true)
            ->count();

        $completedQuizzes = self::where('user_id', $userId)
            ->where('cour_id', $courseId)
            ->where('activity_type', 'quiz')
            ->where('is_completed', true)
            ->count();

        $completedItems = $completedLessons + $completedQuizzes;

        return round(($completedItems / $totalItems) * 100);
    }

    /**
     * Obtenir les statistiques de progression pour un utilisateur
     */
    public static function getUserProgressStats($userId)
    {
        $enrolledCourses = \App\Models\Inscription::where('user_id', $userId)
            ->where('payment_status', 'completed')
            ->with('cour')
            ->get();

        $stats = [];

        foreach ($enrolledCourses as $inscription) {
            $course = $inscription->cour;
            $progress = self::calculateCourseProgress($userId, $course->id);

            // Statistiques des quiz
            $quizStats = \App\Models\QuizResult::where('user_id', $userId)
                ->where('cour_id', $course->id)
                ->selectRaw('COUNT(*) as total_attempts, AVG(score) as avg_score, MAX(score) as best_score')
                ->first();

            $stats[] = [
                'course_id' => $course->id,
                'course_title' => $course->titre,
                'progress_percentage' => $progress,
                'quiz_attempts' => $quizStats->total_attempts ?? 0,
                'quiz_avg_score' => round($quizStats->avg_score ?? 0, 1),
                'quiz_best_score' => $quizStats->best_score ?? 0,
                'enrolled_at' => $inscription->created_at,
            ];
        }

        return $stats;
    }
}
