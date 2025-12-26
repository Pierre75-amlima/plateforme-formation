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
            // Champs pour le suivi des progrès
            $table->boolean('is_completed')->default(false)->after('metadata'); // Marquer si l'activité est terminée
            $table->integer('progress_percentage')->nullable()->after('is_completed'); // Pourcentage de progression (0-100)
            $table->timestamp('completed_at')->nullable()->after('progress_percentage'); // Date de complétion

            // Index pour optimiser les requêtes de progression
            $table->index(['user_id', 'cour_id', 'is_completed']);
            $table->index(['user_id', 'cour_id', 'activity_type', 'is_completed']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('historiques', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'cour_id', 'is_completed']);
            $table->dropIndex(['user_id', 'cour_id', 'activity_type', 'is_completed']);

            $table->dropColumn(['is_completed', 'progress_percentage', 'completed_at']);
        });
    }
};
