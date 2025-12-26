<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
    ];

    /**
     * Relation avec les cours associés à cette catégorie.
     */

    public function cours()
    {
        return $this->hasMany(\App\Models\Cours::class, 'categorie_id');
    }
}
