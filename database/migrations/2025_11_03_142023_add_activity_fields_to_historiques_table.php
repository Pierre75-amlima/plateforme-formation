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
        Schema::table('historiques', function (Blueprint $table) {
            // Étendre l'enum action pour inclure plus de types d'activités
            $table->enum('action', [
                'viewed', 'started', 'completed',
                'course_enrolled', 'video_viewed', 'document_downloaded',
                'live_session_attended', 'quiz_completed', 'certificate_obtained'
            ])->change();

            // Ajouter les nouveaux champs pour l'historique détaillé
            $table->string('activity_type')->nullable()->after('action'); // Type d'activité (course, lesson, quiz, etc.)
            $table->unsignedBigInteger('content_id')->nullable()->after('activity_type'); // ID du contenu spécifique
            $table->string('content_type')->nullable()->after('content_id'); // Type de contenu (video, document, quiz, live)
            $table->integer('score')->nullable()->after('content_type'); // Score pour les quiz
            $table->integer('duration')->nullable()->after('score'); // Durée en minutes pour vidéos/sessions
            $table->json('metadata')->nullable()->after('duration'); // Données supplémentaires en JSON

            // Index pour optimiser les requêtes
            $table->index(['user_id', 'activity_type']);
            $table->index(['user_id', 'content_type']);
            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('historiques', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'activity_type']);
            $table->dropIndex(['user_id', 'content_type']);
            $table->dropIndex(['user_id', 'created_at']);

            $table->dropColumn(['activity_type', 'content_id', 'content_type', 'score', 'duration', 'metadata']);

            // Revenir à l'enum original
            $table->enum('action', ['viewed', 'completed', 'started'])->change();
        });
    }
};
