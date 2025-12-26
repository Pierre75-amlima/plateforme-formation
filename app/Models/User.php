<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, HasApiTokens, HasRoles, Notifiable;

    /**
     * The guard_name for Spatie permissions.
     */
    protected string $guard_name = 'web';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nom', 
        'prenom', 
        'email', 
        'telephone', 
        'email_verified_at', 
        'password', 
        'cv', 
        'domaine_formation', 
        'isActive', 
        'photo', 
        'verification_code', 
        'connexion_code',
        'formateur_status',
        'remember_token', 
        'created_at', 
        'updated_at'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'verification_code', // Masquer le code de vérification dans les réponses JSON
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Generate a verification code for the user.
     */
    public function generateVerificationCode(): void
    {
        $this->verification_code = rand(100000, 999999); // Génère un code à 6 chiffres
        $this->save();
    }

    /**
     * Check if the user is a formateur with approved status.
     */
    public function isApprovedFormateur(): bool
    {
        if (!method_exists($this, 'hasRole')) {
            return false;
        }
        return $this->formateur_status === 'approved' && $this->hasRole('Formateur');
    }

    /**
     * Check if the user is a pending formateur.
     */
    public function isPendingFormateur(): bool
    {
        if (!method_exists($this, 'hasRole')) {
            return false;
        }
        return $this->formateur_status === 'approved' && !$this->hasRole('Formateur');
    }

public function getPhotoUrlAttribute()
{
    // Retourne l'avatar par défaut si pas de photo
    if (empty($this->photo)) {
        return asset('images/default-avatar.jpeg');
    }

    $photo = $this->photo;

    // Si c'est déjà une URL absolue, la retourner telle quelle
    if (preg_match('/^https?:\/\//', $photo)) {
        return $photo;
    }

    // Nettoyer les préfixes redondants possibles
    $photo = preg_replace('#^/storage/#', '', $photo);
    $photo = preg_replace('#^storage/#', '', $photo);

    // Utiliser le disque `public` pour construire l'URL (renvoie /storage/....)
    // Retourner un chemin relatif vers `public/storage/...` pour éviter
    // les problèmes de host/port (ex: APP_URL différent du serveur utilisé)
    return '/storage/' . ltrim($photo, '/');
}

/**
 * Send the password reset notification.
 *
 * @param  string  $token
 * @return void
 */
public function sendPasswordResetNotification($token)
{
    // Use the framework's ResetPassword notification so tests that expect
    // Illuminate\Auth\Notifications\ResetPassword pass correctly.
    $this->notify(new \Illuminate\Auth\Notifications\ResetPassword($token));
}

/**
 * Virtual accessor for `name` to remain compatible with Laravel Breeze tests.
 */
public function getNameAttribute(): string
{
    $prenom = $this->attributes['prenom'] ?? '';
    $nom = $this->attributes['nom'] ?? '';
    return trim(($prenom ? $prenom . ' ' : '') . $nom);
}

/**
 * Virtual mutator for `name` to allow setting full name in one field.
 * Splits last word as `nom` (last name) and the rest as `prenom` (first name).
 */
public function setNameAttribute($value): void
{
    $parts = array_values(array_filter(explode(' ', trim($value))));
    if (count($parts) === 0) {
        $this->attributes['prenom'] = '';
        $this->attributes['nom'] = '';
        return;
    }
    if (count($parts) === 1) {
        $this->attributes['prenom'] = $parts[0];
        $this->attributes['nom'] = '';
        return;
    }

    $this->attributes['nom'] = array_pop($parts);
    $this->attributes['prenom'] = implode(' ', $parts);
}
}