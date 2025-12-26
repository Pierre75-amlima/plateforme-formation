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
            $table->enum('action', [
                'viewed', 'started', 'completed',
                'course_enrolled', 'video_viewed', 'document_downloaded',
                'live_session_attended', 'quiz_completed', 'certificate_obtained',
                'user_registered'
            ])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('historiques', function (Blueprint $table) {
            $table->enum('action', [
                'viewed', 'started', 'completed',
                'course_enrolled', 'video_viewed', 'document_downloaded',
                'live_session_attended', 'quiz_completed', 'certificate_obtained'
            ])->change();
        });
    }
};
