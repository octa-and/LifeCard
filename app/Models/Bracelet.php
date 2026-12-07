<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bracelet extends Model
{
    protected $fillable = [
        'uid',
        'codigo_activacion',
        'token_publico',
        'nombre',
        'user_id',
        'estado',
        'fecha_vinculacion',
    ];

    protected $casts = [
        'fecha_vinculacion' => 'datetime',
    ];

    /**
     * Usuario propietario de la pulsera
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Verifica si la pulsera está vinculada
     */
    public function estaVinculada()
    {
        return $this->estado === 'vinculada';
    }

    /**
     * Verifica si la pulsera está disponible
     */
    public function estaDisponible()
    {
        return $this->estado === 'disponible';
    }

    /**
     * Verifica si la pulsera está desactivada
     */
    public function estaDesactivada()
    {
        return $this->estado === 'desactivada';
    }
}