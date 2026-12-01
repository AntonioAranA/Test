<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bus;
use Illuminate\Http\Request;

class BusController extends Controller
{
    public function index()
    {
        $buses = Bus::withCount(['pagos as pagos_count' => fn ($q) => $q->where('estado', 'pagado')])
            ->orderBy('patente')
            ->get();

        return view('admin.buses.index', compact('buses'));
    }

    public function store(Request $request)
    {
        $request->merge(['patente' => strtoupper(trim((string) $request->patente))]);

        $data = $request->validate([
            'patente' => 'required|string|max:10|unique:buses,patente',
        ]);

        Bus::create($data);

        return back()->with('ok', 'Bus agregado.');
    }

    public function show(Request $request, Bus $bus)
    {
        $base = rtrim($request->query('base', $request->getSchemeAndHttpHost()), '/');
        $url = $base . route('pagos.create', $bus, false);

        return view('admin.buses.show', compact('bus', 'url', 'base'));
    }

    public function afiche(Request $request, Bus $bus)
    {
        $base = rtrim($request->query('base', $request->getSchemeAndHttpHost()), '/');
        $url = $base . route('pagos.create', $bus, false);

        return view('admin.buses.afiche', compact('bus', 'url'));
    }

    public function toggle(Bus $bus)
    {
        $bus->update(['activo' => ! $bus->activo]);

        return back()->with('ok', $bus->activo ? 'Bus activado.' : 'Bus desactivado.');
    }
}
