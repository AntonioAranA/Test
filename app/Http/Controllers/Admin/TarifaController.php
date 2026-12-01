<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tarifa;
use Illuminate\Http\Request;

class TarifaController extends Controller
{
    public function index()
    {
        $tarifas = Tarifa::orderBy('origen')->orderBy('destino')->get();

        return view('admin.tarifas.index', compact('tarifas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'origen' => 'required|string|max:60',
            'destino' => 'required|string|max:60',
            'precio' => 'required|integer|min:0|max:1000000',
        ]);

        if (Tarifa::where('origen', $data['origen'])->where('destino', $data['destino'])->exists()) {
            return back()->withErrors(['origen' => 'Ese recorrido ya existe.'])->withInput();
        }

        Tarifa::create($data);

        return back()->with('ok', 'Tarifa agregada.');
    }

    public function update(Request $request, Tarifa $tarifa)
    {
        $tarifa->update($request->validate([
            'precio' => 'required|integer|min:0|max:1000000',
        ]));

        return back()->with('ok', 'Precio actualizado.');
    }

    public function toggle(Tarifa $tarifa)
    {
        $tarifa->update(['activa' => ! $tarifa->activa]);

        return back()->with('ok', $tarifa->activa ? 'Tarifa activada.' : 'Tarifa desactivada.');
    }
}
