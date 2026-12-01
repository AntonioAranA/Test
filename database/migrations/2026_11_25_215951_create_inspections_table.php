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
        Schema::create('inspections', function (Blueprint $table) {
            $table->id();
            $table->dateTime('fecha_hora');
            $table->string('patente');
            $table->string('conductor_1');
            $table->string('conductor_2')->nullable();
            $table->date('licencia_a3_vigente_hasta')->nullable();
            $table->string('origen_destino');
            $table->unsignedInteger('kilometraje_inicial');
            $table->time('horario_salida');
            $table->unsignedTinyInteger('cumple')->default(0);
            $table->unsignedTinyInteger('no_cumple')->default(0);
            $table->unsignedTinyInteger('na')->default(0);
            $table->string('resultado'); // APROBADO / RECHAZADO
            $table->text('observaciones')->nullable();
            $table->string('firma_conductor')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inspections');
    }
};
