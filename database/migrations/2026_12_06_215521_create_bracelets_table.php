<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bracelets', function (Blueprint $table) {

            $table->id();

            // Identificador interno / lote
            $table->string('uid')->unique();

            // Código usado durante la activación
            $table->string('codigo_activacion')->unique();

            // Token grabado físicamente en el NFC
            $table->uuid('token_publico')->unique();

            // Nombre amigable para el usuario
            $table->string('nombre')->nullable();

            // Propietario de la pulsera
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Estado de la pulsera
            $table->enum('estado', [
                'disponible',
                'vinculada',
                'desactivada'
            ])->default('disponible');

            // Fecha de activación
            $table->timestamp('fecha_vinculacion')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bracelets');
    }
};