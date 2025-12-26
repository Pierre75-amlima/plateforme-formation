<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCoursTable extends Migration
{
    public function up()
    {
        Schema::create('cours', function (Blueprint $table) {
            $table->id();
            $table->string('titre', 255);
            $table->text('description');
            $table->decimal('prix', 20, 2)->nullable();
            $table->string('image', 1000);
            $table->boolean('is_published')->default(false);
            $table->boolean('is_free')->default(false)->nullable();
            $table->unsignedBigInteger('user_id')->nullable(); // Ajout de la colonne user_id
            $table->unsignedBigInteger('categorie_id'); // Ajout de la colonne categorie_id
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('categorie_id')->references('id')->on('categories')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('cours');
    }
}