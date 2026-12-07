<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactoEmergencia extends Model
{
    protected $table = 'contactos_emergencia';

    protected $fillable = [
        'perfil_medico_id',
        'nombre',
        'telefono',
        'parentesco',
        'principal'
    ];

    public function perfilMedico()
    {
        return $this->belongsTo(PerfilMedico::class);
    }
}