<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assurance_specialite', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('idassurance');
            $table->unsignedBigInteger('idspecialite');
            $table->decimal('prix', 10, 2);
            $table->string('taux_remboursement');
            $table->timestamps();

            $table->foreign('idassurance')
                  ->references('idassurance')
                  ->on('assurances')
                  ->onDelete('cascade');

            $table->foreign('idspecialite')
                  ->references('idspecialite')
                  ->on('specialites')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assurance_specialite');
    }
};