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
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bus_id')->constrained('buses')->cascadeOnDelete();
            $table->foreignId('tarifa_id')->constrained('tarifas')->cascadeOnDelete();
            $table->unsignedTinyInteger('cantidad')->default(1);
            $table->unsignedInteger('monto');
            $table->string('estado')->default('pendiente'); // pendiente | pagado | rechazado
            $table->string('codigo', 12)->unique();
            $table->dateTime('pagado_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
