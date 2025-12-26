<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificat extends Model
{
    use HasFactory;

    protected $fillable = [
        'date_emission',
        'titre',
        'contenu',
        'download_url',
        'user_id',
        'cour_id',
        'duree_formation',
        'score_obtenu',
        'nom_apprenant',
        'signature_admin',
        'signature_formateur',
        'logo_entreprise',
        'contact_info',
        'certificate_number',
        'sent_by_email',
    ];

    protected $casts = [
        'date_emission' => 'datetime',
        'sent_by_email' => 'boolean',
    ];

    /**
     * Générer un numéro de certificat unique
     */
    public static function generateCertificateNumber()
    {
        do {
            $number = 'CERT-' . date('Y') . '-' . strtoupper(substr(md5(uniqid()), 0, 8));
        } while (self::where('certificate_number', $number)->exists());

        return $number;
    }

    /**
     * Relation avec l'apprenant (utilisateur).
     */
    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

    /**
     * Relation avec le cours associé.
     */
    public function cour()
    {
        return $this->belongsTo('App\Models\Cours');
    }
}
