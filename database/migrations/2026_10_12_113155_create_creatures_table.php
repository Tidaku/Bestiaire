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
        Schema::create('creatures', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 50);                    // VARCHAR(50), obligatoire
            $table->string('type', 20);                   // VARCHAR(20), obligatoire
            $table->unsignedInteger('points_de_vie');     // entier positif, obligatoire
            $table->unsignedInteger('attaque');           // entier positif, obligatoire
            $table->text('description')->nullable();      // texte long, peut rester vide (NULL)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('creatures');
    }
};
