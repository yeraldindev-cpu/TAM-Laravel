<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('historial_comparaciones', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->string('detalle_comparacion', 100);
            $table->foreignId('producto_id_1')->constrained('productos');
            $table->foreignId('producto_id_2')->constrained('productos');
            $table->foreignId('producto_id_3')->nullable()->constrained('productos');
            $table->foreignId('producto_id_4')->nullable()->constrained('productos');
            $table->foreignId('usuario_id')->constrained('usuarios')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historial_comparaciones');
    }
};
