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
        Schema::create('contenus', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->text('texte');
            $table->date('date_creation');
            $table->enum('statut', ['valide', 'en_attente', 'rejete'])->default('en_attente');
            $table->boolean('parent_id')->default(null);
            $table->date('date_validation')->nullable();
            $table->unsignedBigInteger('id_type');
            $table->foreign('id_type')->references('id')->on('typecontenus')->onDelete('cascade');
            $table->unsignedBigInteger('id_auteur');
            $table->foreign('id_auteur')->references('id')->on('utilisateurs')->onDelete('cascade');
            $table->unsignedBigInteger('id_langue');
            $table->foreign('id_langue')->references('id')->on('langues')->onDelete('cascade');
            $table->unsignedBigInteger('id_region');
            $table->foreign('id_region')->references('id')->on('regions')->onDelete('cascade');
            $table->unsignedBigInteger('id_moderateur');
            $table->foreign('id_moderateur')->references('id')->on('utilisateurs')->onDelete('cascade');
            $table->timestamps();
        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contenus');
    }
};

