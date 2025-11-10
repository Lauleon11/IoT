<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('comandos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plantilla_id')->constrained()->cascadeOnDelete();
            $table->string('nombre');
            $table->string('clave');
            $table->json('payload_schema')->nullable();
            $table->timestamps();
            $table->unique(['plantilla_id','clave']);
        });
    }
    public function down(): void { Schema::dropIfExists('comandos'); }
};