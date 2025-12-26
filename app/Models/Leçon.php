<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Leçon extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'contenu',
        'video_url',
        'document_url',
        'live_link',
        'duree',
        'description',
        'is_publie',
        'is_published',
        'start_time',
        'end_time',
        'module_id',
        'cour_id',
        'user_id',
    ];

    /**
     * Relation avec le cours associé.
     */
    public function module()
    {
        return $this->belongsTo('App\Models\Module');
    }

    /**
     * Relation avec le cours associé.
     */

    public function cour()
    {
        return $this->belongsTo('App\Models\Cours');
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
}
