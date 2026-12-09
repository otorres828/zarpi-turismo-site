<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agencia_viajero', function (Blueprint $table) {
            $table->unsignedBigInteger('agencia_id');
            $table->unsignedBigInteger('viajero_id');
            $table->primary(['agencia_id', 'viajero_id']);
            $table->index('viajero_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agencia_viajero');
    }
};
