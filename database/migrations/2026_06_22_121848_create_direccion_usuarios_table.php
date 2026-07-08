<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('direccion_usuarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->cascadeOnDelete();
            $table->string('direccion', 150);
            $table->string('barrio', 100)->nullable();
            $table->string('ciudad', 100);
            $table->string('departamento', 100);
            $table->string('pais', 100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('direccion_usuarios');
    }
};
