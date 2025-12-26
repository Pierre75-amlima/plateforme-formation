<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;

class Apprenant extends Authenticatable
{
    use HasFactory, HasApiTokens, HasRoles, Notifiable;
    protected $guard_name = 'apprenants';

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'photo_url',
        'email_verified_at',
        'password',
        'code',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relationship with Historique
    public function historiques()
    {
        return $this->hasMany(Historique::class, 'user_id');
    }

    // Boot method to log registration
    protected static function boot()
    {
        parent::boot();

        static::created(function ($apprenant) {
            Historique::create([
                'user_id' => $apprenant->id,
                'cour_id' => null,
                'action' => 'user_registered',
                'detail' => 'Inscription générale à la plateforme',
                'activity_type' => 'registration',
                'is_completed' => true,
                'progress_percentage' => 100,
                'completed_at' => now(),
            ]);
        });
    }
}
