<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('justificantes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('registro_id')->constrained('registro_asistencias')->onDelete('cascade');

            $table->text('motivo');
            $table->string('documento_url')->nullable();
            $table->enum('estado_aprobacion', ['pendiente', 'aceptado', 'rechazado'])->default('pendiente');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('justificantes');
    }
};
