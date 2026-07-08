<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_completo', 100);
            $table->string('tipo_documento', 10);
            $table->string('identificacion', 20)->unique();
            $table->date('fecha_nacimiento');
            $table->string('email', 100)->unique();
            $table->string('password', 100);
            $table->boolean('verificado');
            $table->string('token_verificacion', 255)->nullable();
            $table->string('user_name', 100)->unique();
            $table->string('foto_perfil', 255)->nullable();
            $table->foreignId('rol_id')->constrained('roles');
            $table->integer('estado')->default(1);
            $table->timestamps();
            $table->foreignId('created_by')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->foreignId('disabled_by')->nullable()->constrained('usuarios')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
