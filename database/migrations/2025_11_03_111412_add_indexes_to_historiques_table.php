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
            $table->index('user_id');
            $table->index('cour_id');
            $table->index('action');
            $table->index('date_cours_finalise');
            $table->index('updated_at');
            $table->index(['user_id', 'cour_id']);
            $table->index(['user_id', 'action']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('historiques', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['cour_id']);
            $table->dropIndex(['action']);
            $table->dropIndex(['date_cours_finalise']);
            $table->dropIndex(['updated_at']);
            $table->dropIndex(['user_id', 'cour_id']);
            $table->dropIndex(['user_id', 'action']);
        });
    }
};
