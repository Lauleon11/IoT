<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('telemetrias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plantilla_id')->constrained()->cascadeOnDelete();
            $table->string('nombre');
            $table->string('clave');
            $table->string('tipo'); // number, string, bool
            $table->string('unidad')->nullable();
            $table->text('descripcion')->nullable();
            $table->decimal('min', 10, 2)->nullable();
            $table->decimal('max', 10, 2)->nullable();
            $table->integer('frecuencia')->nullable();
            $table->timestamps();

            $table->unique(['plantilla_id','clave']);
        });
    }
    public function down(): void { Schema::dropIfExists('telemetrias'); }
};