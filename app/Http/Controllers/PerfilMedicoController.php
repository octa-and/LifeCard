<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\PerfilMedico;
use App\Models\ContactoEmergencia;


class PerfilMedicoController extends Controller
{
    public function create()
    {
        return view('perfilMedico.create');
    }

    public function store(Request $request)
{
    $perfil = PerfilMedico::create([
        'user_id' => auth()->id(),
        'sexo' => $request->sexo,
        'fecha_nacimiento' => $request->fecha_nacimiento,
        'tipo_sangre' => $request->tipo_sangre,
        'alergias' => $request->alergias,
        'condiciones_medicas' => $request->condiciones_medicas,
        'medicamentos' => $request->medicamentos,
        'condiciones_especiales' => $request->condiciones_especiales,
    ]);

    foreach ($request->contactos as $contacto)
    {
        if (!empty($contacto['nombre']))
        {
            ContactoEmergencia::create([
                'perfil_medico_id' => $perfil->id,
                'nombre' => $contacto['nombre'],
                'telefono' => $contacto['telefono'],
                'parentesco' => $contacto['parentesco']
            ]);
        }
    }
    return redirect()->route('bracelets.create')->with('success', 'Perfil médico guardado correctamente.');
}

    public function show()
    {
        $perfil = PerfilMedico::where(
            'user_id',
            auth()->id()
        )->first();

        return view(
            'perfilMedico.show',
            compact('perfil')
        );
    }

    public function edit()
{
    $perfil = PerfilMedico::with(
        'contactosEmergencia'
    )
    ->where(
        'user_id',
        auth()->id()
    )
    ->firstOrFail();

    return view(
        'perfilMedico.edit',
        compact('perfil')
    );
}

    public function update(Request $request)
{
    $perfil = PerfilMedico::where(
        'user_id',
        auth()->id()
    )->firstOrFail();

    $perfil->update([

        'sexo' => $request->sexo,

        'fecha_nacimiento' => $request->fecha_nacimiento,

        'tipo_sangre' => $request->tipo_sangre,

        'estatura' => $request->estatura,

        'peso' => $request->peso,

        'alergias' => $request->alergias,

        'condiciones_medicas' => $request->condiciones_medicas,

        'medicamentos' => $request->medicamentos,

        'condiciones_especiales' => $request->condiciones_especiales

    ]);

    return redirect()
        ->route('perfil-medico.show')
        ->with(
            'success',
            'Perfil actualizado correctamente.'
        );
}
}