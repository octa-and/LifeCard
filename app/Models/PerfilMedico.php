<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PerfilMedico extends Model
{
    protected $table = 'perfil_medicos';

    protected $fillable = [
        'user_id',
        'foto',
        'sexo',
        'fecha_nacimiento',
        'tipo_sangre',
        'estatura',
        'peso',
        'alergias',
        'condiciones_medicas',
        'medicamentos',
        'condiciones_especiales'
    ];

    public function user()
{
    return $this->belongsTo(User::class);
}

public function contactosEmergencia()
{
    return $this->hasMany(
        ContactoEmergencia::class
    );
}

}
