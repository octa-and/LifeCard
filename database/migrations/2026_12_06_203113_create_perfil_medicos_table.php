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
        Schema::create('perfil_medicos', function (Blueprint $table) {

    $table->id();

    $table->foreignId('user_id')
          ->constrained()
          ->onDelete('cascade');

    $table->string('foto')->nullable();

    $table->enum('sexo', [
        'Masculino',
        'Femenino',
        'Otro'
    ]);

    $table->date('fecha_nacimiento');

    $table->string('tipo_sangre');

    $table->decimal('estatura', 5, 2)->nullable();

    $table->decimal('peso', 5, 2)->nullable();

    $table->text('alergias')->nullable();

    $table->text('condiciones_medicas')->nullable();

    $table->text('medicamentos')->nullable();

    $table->text('condiciones_especiales')->nullable();

    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perfil_medicos');
    }
};
