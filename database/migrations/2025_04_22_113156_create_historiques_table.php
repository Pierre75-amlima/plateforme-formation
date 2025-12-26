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
        Schema::create('historiques', function (Blueprint $table) {
            $table->id();
            $table->dateTime('date_cours_finalise')->nullable();
            $table->enum('action', ['viewed', 'completed', 'started']);
            $table->text('detail')->nullable();
            $table->unsignedBigInteger('cour_id');
            $table->unsignedBigInteger('user_id');
            $table->timestamps();

            $table->foreign('cour_id')->references('id')->on('cours')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historiques');
    }
};