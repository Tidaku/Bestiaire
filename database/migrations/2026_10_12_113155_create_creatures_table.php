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
            $table->string('nom'); // nom de la créature
            $table->string('type');
            $table->integer('points_de_vie')->unsigned(); //entier positif
            $table->integer('attaque')->unsigned();
            $table->longText('description')->nullable(); // description de la créature, peut être vide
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
