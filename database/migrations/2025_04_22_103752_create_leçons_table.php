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
        Schema::create('leçons', function (Blueprint $table) {
            $table->id();
            $table->string('titre', 1000);
            $table->enum('contenu', ['video', 'document', 'live']);
            $table->string('video_url', 1000)->nullable();
            $table->string('document_url', 1000)->nullable();
            $table->string('live_link', 1000)->nullable();
            $table->string('duree')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_publie')->default(false)->nullable();
            $table->timestamp('start_time')->nullable();
            $table->unsignedBigInteger('module_id')->nullable();
            $table->unsignedBigInteger('cour_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();

            $table->foreign('module_id')->references('id')->on('modules')->onDelete('cascade');
            $table->foreign('cour_id')->references('id')->on('cours')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leçons');
    }
};