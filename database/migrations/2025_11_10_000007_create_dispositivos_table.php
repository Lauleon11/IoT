<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('dispositivos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plantilla_id')->constrained()->cascadeOnDelete();
            $table->string('nombre');
            $table->string('identificador')->unique();
            $table->string('tipo'); // real|simulado
            $table->string('estado')->default('activo');
            $table->json('config')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('dispositivos'); }
};