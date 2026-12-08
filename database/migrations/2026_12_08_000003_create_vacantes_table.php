<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vacantes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleador_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('categoria_id')->constrained('categorias')->restrictOnDelete();
            $table->foreignId('zona_id')->constrained('zonas')->restrictOnDelete();
            $table->string('titulo', 80);
            $table->text('descripcion');
            $table->string('requisitos', 300)->nullable();
            $table->decimal('pago', 8, 2);
            $table->enum('tipo_pago', ['hora', 'dia', 'semana', 'trabajo']);
            $table->unsignedTinyInteger('puestos')->default(1);
            $table->date('vigente_hasta')->nullable();
            $table->enum('estado', ['abierta', 'cerrada', 'cubierta', 'suspendida'])->default('abierta');
            $table->string('motivo_suspension', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['estado', 'categoria_id']);
            $table->index(['estado', 'zona_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vacantes');
    }
};
