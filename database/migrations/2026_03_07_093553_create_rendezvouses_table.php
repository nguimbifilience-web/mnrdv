<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rendezvous', function (Blueprint $table) {
            $table->id('idrendezvous');
            $table->date('date_rdv');
            $table->time('heure_rdv');
            $table->string('motif');
            $table->string('notes')->nullable();
            $table->string('statut')->default('en attente');
            $table->unsignedBigInteger('idpatient');
            $table->unsignedBigInteger('idmedecin');
            $table->timestamps();

            $table->foreign('idpatient')
                  ->references('idpatient')
                  ->on('patients')
                  ->onDelete('cascade');

            $table->foreign('idmedecin')
                  ->references('idmedecin')
                  ->on('medecins')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rendezvous');
    }
};
