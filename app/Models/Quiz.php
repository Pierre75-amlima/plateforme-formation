<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'question',
        'options',
        'correct_answers',
        'lecon_id',
        'cour_id',
        'module_id',
        'time_limit',
        'is_active',
        'passing_score',
        'max_attempts',
    ];

    protected $casts = [
        'options' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Relation avec la leçon associée.
     */
    public function lecon()
    {
        return $this->belongsTo('App\Models\Leçon');
    }

    /**
     * Relation avec le cours associé.
     */
    public function cour()
    {
        return $this->belongsTo('App\Models\Cours');
    }

    /**
     * Relation avec le module associé.
     */
    public function module()
    {
        return $this->belongsTo('App\Models\Module');
    }

    /**
     * Relation avec les résultats du quiz.
     */
    public function quizResults()
    {
        return $this->hasMany('App\Models\QuizResult');
    }

    /**
     * Vérifier si l'utilisateur peut passer le quiz
     */
    public function canUserTakeQuiz($userId)
    {
        $attempts = QuizResult::where('user_id', $userId)
            ->where('quiz_id', $this->id)
            ->count();

        return $attempts < $this->max_attempts;
    }

    /**
     * Obtenir les résultats du quiz pour un utilisateur
     */
    public function getUserResults($userId)
    {
        return QuizResult::where('user_id', $userId)
            ->where('quiz_id', $this->id)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
