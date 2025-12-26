<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'ordre',
        'cour_id',
    ];

    /**
     * Relation avec le cours associé.
     */
    public function cour()
    {
        return $this->belongsTo(Cours::class, 'cour_id'); // <-- préciser la clé étrangère
    }

    public function lecons()
    {
    return $this->hasMany(\App\Models\Leçon::class, 'module_id');
    }
}