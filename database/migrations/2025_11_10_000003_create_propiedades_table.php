<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('propiedades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plantilla_id')->constrained()->cascadeOnDelete();
            $table->string('nombre');
            $table->string('clave');
            $table->string('tipo'); // string, number, bool, json
            $table->json('valor_por_defecto')->nullable();
            $table->timestamps();
            $table->unique(['plantilla_id','clave']);
        });
    }
    public function down(): void { Schema::dropIfExists('propiedades'); }
};