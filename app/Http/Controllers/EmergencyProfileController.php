<?php

namespace App\Http\Controllers;

use App\Models\Bracelet;

class EmergencyProfileController extends Controller
{
    public function show($token)
    {
        $bracelet = Bracelet::with([
    'user.perfilMedico.contactosEmergencia'
])
->where('token_publico', $token)
->firstOrFail();

        if ($bracelet->estado !== 'vinculada')
        {
            abort(404);
        }

        $user = $bracelet->user;

        $perfil = $user->perfilMedico;

        return view(
            'emergency.show',
            compact(
                'bracelet',
                'user',
                'perfil'
            )
        );
    }
}
