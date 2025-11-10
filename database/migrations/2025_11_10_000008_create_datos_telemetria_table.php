<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('dato_telemetrias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dispositivo_id')->constrained()->cascadeOnDelete();
            $table->string('metric_key');
            $table->string('value');
            $table->timestamp('recorded_at');
            $table->json('payload')->nullable();
            $table->timestamps();
            $table->index(['dispositivo_id', 'recorded_at']);
        });
    }
    public function down(): void { Schema::dropIfExists('dato_telemetrias'); }
};