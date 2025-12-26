<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'quiz_id',
        'cour_id',
        'module_id',
        'answers',
        'score',
        'total_questions',
        'correct_answers',
        'passed',
        'time_taken',
    ];

    protected $casts = [
        'answers' => 'array',
        'passed' => 'boolean',
    ];

    /**
     * Relation avec l'apprenant (utilisateur).
     */
    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

    /**
     * Relation avec le quiz associé.
     */
    public function quiz()
    {
        return $this->belongsTo('App\Models\Quiz');
    }

    /**
     * Relation avec le cours associé.
     */
    public function cour()
    {
        return $this->belongsTo('App\Models\Cours');
    }

    /**
     * Relation avec le module associé (optionnel).
     */
    public function module()
    {
        return $this->belongsTo('App\Models\Module');
    }
}
