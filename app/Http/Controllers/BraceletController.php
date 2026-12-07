<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bracelet;

class BraceletController extends Controller
{
    public function index()
    {
        $bracelets = Bracelet::where('user_id', auth()->id())
            ->orderByDesc('fecha_vinculacion')
            ->orderByDesc('created_at')
            ->get();

        return view('mis-pulseras.index', compact('bracelets'));
    }

    public function create()
    {
        return view('bracelets.create');
    }

            public function store(Request $request)
        {
            $request->validate([
                'codigo_activacion' => 'required|string'
            ]);

            $bracelet = Bracelet::where(
                'codigo_activacion',
                $request->codigo_activacion
            )->first();

            if (!$bracelet) {
                return back()->withErrors([
                    'codigo_activacion' =>
                    'El código de activación no existe.'
                ]);
            }

            if ($bracelet->estado === 'vinculada') {
                return back()->withErrors([
                    'codigo_activacion' =>
                    'Esta pulsera ya ha sido vinculada.'
                ]);
            }

            $bracelet->update([
                'user_id' => auth()->id(),
                'estado' => 'vinculada',
                'fecha_vinculacion' => now()
            ]);

            return redirect()
                ->route('dashboard')
                ->with(
                    'success',
                    'Pulsera vinculada correctamente.'
                );
        }

    public function update(Request $request, Bracelet $bracelet)
    {
        if ($bracelet->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'nombre' => 'nullable|string|max:100',
        ]);

        $bracelet->update([
            'nombre' => $validated['nombre'] ?? null,
        ]);

        return redirect()
            ->route('bracelets.index')
            ->with('success', 'Nombre de la pulsera actualizado correctamente.');
    }

    public function disable(Bracelet $bracelet)
    {
        if ($bracelet->user_id !== auth()->id()) {
            abort(403);
        }

        $bracelet->update([
            'estado' => 'desactivada',
        ]);

        return redirect()
            ->route('bracelets.index')
            ->with('success', 'Pulsera desactivada correctamente.');
    }
}