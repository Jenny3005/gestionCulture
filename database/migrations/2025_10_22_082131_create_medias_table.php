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
        Schema::create('medias', function (Blueprint $table) {
            $table->id();
            $table->string('chemin');
            $table->string('description');
            $table->unsignedBigInteger('id_type');
            $table->foreign('id_type')->references('id')->on('typemedias')->onDelete('cascade');
            $table->unsignedBigInteger('id_contenu');
            $table->foreign('id_contenu')->references('id')->on('typecontenus')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medias');
    }
};