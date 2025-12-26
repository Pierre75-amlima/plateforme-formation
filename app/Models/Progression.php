<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Progression extends Model
{
    use HasFactory;

    protected $fillable = [
        'date_completion',
        'user_id',
        'lecon_id',
    ];

    /**
     * Relation avec l'apprenant (utilisateur).
     */
    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

    /**
     * Relation avec la leçon associée.
     */
    public function lecon()
    {
        return $this->belongsTo('App\Models\Leçon');
    }
}