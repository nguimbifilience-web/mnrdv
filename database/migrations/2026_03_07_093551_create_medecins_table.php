<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medecins', function (Blueprint $table) {
            $table->id('idmedecin');
            $table->string('nom');
            $table->string('prenom');
            $table->string('telephone')->nullable();
            $table->string('email')->nullable();
            $table->string('adresse_cabinet');
            $table->integer('tarif_consultation');
            $table->unsignedBigInteger('idspecialite');
            $table->timestamps();

            $table->foreign('idspecialite')
                  ->references('idspecialite')
                  ->on('specialites')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medecins');
    }
};

