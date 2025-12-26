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
        Schema::table('quizzes', function (Blueprint $table) {
            $table->unsignedBigInteger('cour_id')->nullable()->after('lecon_id');
            $table->unsignedBigInteger('module_id')->nullable()->after('cour_id');
            $table->integer('time_limit')->nullable()->after('correct_answers'); // Limite de temps en minutes
            $table->boolean('is_active')->default(true)->after('time_limit');
            $table->integer('passing_score')->default(70)->after('is_active'); // Score minimum pour réussir
            $table->integer('max_attempts')->default(1)->after('passing_score'); // Nombre max de tentatives

            $table->foreign('cour_id')->references('id')->on('cours')->onDelete('cascade');
            $table->foreign('module_id')->references('id')->on('modules')->onDelete('cascade');

            $table->index(['cour_id', 'is_active']);
            $table->index(['module_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropForeign(['cour_id']);
            $table->dropForeign(['module_id']);
            $table->dropIndex(['cour_id', 'is_active']);
            $table->dropIndex(['module_id', 'is_active']);
            $table->dropColumn(['cour_id', 'module_id', 'time_limit', 'is_active', 'passing_score', 'max_attempts']);
        });
    }
};
