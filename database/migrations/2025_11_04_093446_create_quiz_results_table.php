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
        Schema::create('quiz_results', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('cour_id');
            $table->unsignedBigInteger('module_id')->nullable(); // Pour quiz par module
            $table->json('answers'); // Réponses de l'utilisateur
            $table->integer('score'); // Score obtenu
            $table->integer('total_questions'); // Nombre total de questions
            $table->integer('correct_answers'); // Nombre de bonnes réponses
            $table->boolean('passed')->default(false); // Réussi (score >= 70%)
            $table->integer('time_taken')->nullable(); // Temps pris en secondes
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('cour_id')->references('id')->on('cours')->onDelete('cascade');
            $table->foreign('module_id')->references('id')->on('modules')->onDelete('cascade');

            $table->index(['user_id', 'cour_id']);
            $table->index(['user_id', 'module_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_results');
    }
};
