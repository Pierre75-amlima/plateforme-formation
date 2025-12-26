<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cours extends Model
{
    use HasFactory;

    protected $casts = [
        'reviewed_at' => 'datetime',
        'status' => 'string',
    ];

    protected $fillable = [
        'titre',
        'description',
        'prix',
        'image',
        'is_published',
        'is_free',
        'user_id',
        'categorie_id',
        'status',
        'reviewed_at',
        'reviewed_by',
        'rejection_reason',
    ];

    public function categorie()
    {
        return $this->belongsTo('App\Models\Categorie' );
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function module()
    {
        return $this->hasMany(Module::class, 'cour_id'); // <-- préciser la clé étrangère
    }

    public function lecon()
    {
        return $this->hasMany('App\Models\Leçon' );
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
