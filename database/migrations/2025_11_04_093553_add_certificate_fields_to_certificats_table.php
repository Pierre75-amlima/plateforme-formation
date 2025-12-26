<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('certificats', function (Blueprint $table) {
            $table->integer('duree_formation')->nullable()->after('titre'); // Durée de la formation en heures
            $table->integer('score_obtenu')->nullable()->after('duree_formation'); // Score obtenu au quiz
            $table->string('nom_apprenant')->after('score_obtenu'); // Nom complet de l'apprenant
            $table->string('signature_admin')->nullable()->after('nom_apprenant'); // Signature numérique admin
            $table->string('signature_formateur')->nullable()->after('signature_admin'); // Signature numérique formateur
            $table->string('logo_entreprise')->nullable()->after('signature_formateur'); // Logo entreprise
            $table->text('contact_info')->nullable()->after('logo_entreprise'); // Infos de contact entreprise
            $table->string('certificate_number')->unique()->after('contact_info'); // Numéro unique du certificat
            $table->boolean('sent_by_email')->default(false)->after('certificate_number'); // Certificat envoyé par email
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('certificats', function (Blueprint $table) {
            $table->dropColumn([
                'duree_formation',
                'score_obtenu',
                'nom_apprenant',
                'signature_admin',
                'signature_formateur',
                'logo_entreprise',
                'contact_info',
                'certificate_number',
                'sent_by_email'
            ]);
        });
    }
};
