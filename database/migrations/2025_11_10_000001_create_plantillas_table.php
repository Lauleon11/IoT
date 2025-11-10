<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('plantillas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->string('connection_type')->nullable(); // mqtt, rest, amqp, sdk
            $table->json('connection_config')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('plantillas'); }
};