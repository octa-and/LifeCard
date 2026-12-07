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
    Schema::create('contactos_emergencia', function (Blueprint $table) {
        $table->id();

        $table->foreignId('perfil_medico_id')
            ->constrained('perfil_medicos')
            ->onDelete('cascade');

        $table->string('nombre');

        $table->string('telefono', 20);

        $table->string('parentesco');

        $table->boolean('principal')
            ->default(false);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contactos_emergencia');
    }
};
