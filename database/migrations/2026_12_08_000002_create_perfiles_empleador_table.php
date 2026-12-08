<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('perfiles_empleador', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->restrictOnDelete();
            $table->enum('tipo', ['negocio', 'particular'])->default('particular');
            $table->string('nombre_negocio', 100)->nullable();
            $table->foreignId('zona_id')->constrained('zonas')->restrictOnDelete();
            $table->foreignId('aprobado_por')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('aprobado_en')->nullable();
            $table->string('motivo_rechazo', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('perfiles_empleador');
    }
};
