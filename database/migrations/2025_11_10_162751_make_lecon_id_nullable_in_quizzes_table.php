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
            $table->dropForeign(['lecon_id']);
            $table->unsignedBigInteger('lecon_id')->nullable()->change();
            $table->foreign('lecon_id')->references('id')->on('leçons')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropForeign(['lecon_id']);
            $table->unsignedBigInteger('lecon_id')->nullable(false)->change();
            $table->foreign('lecon_id')->references('id')->on('leçons')->onDelete('cascade');
        });
    }
};
