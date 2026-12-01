<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Models\Pago;
use App\Models\Tarifa;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PagoPublicoController extends Controller
{
    // El pasajero escanea el QR y llega aquí
    public function create(Bus $bus)
    {
        abort_unless($bus->activo, 404);

        $tarifas = Tarifa::where('activa', true)->orderBy('origen')->orderBy('destino')->get();

        return view('pagos.create', compact('bus', 'tarifas'));
    }

    // Crea el pago pendiente y lo manda a la "pasarela" falsa
    public function store(Request $request, Bus $bus)
    {
        abort_unless($bus->activo, 404);

        $data = $request->validate([
            'tarifa_id' => 'required|exists:tarifas,id',
            'cantidad' => 'required|integer|min:1|max:5',
        ]);

        $tarifa = Tarifa::where('activa', true)->findOrFail($data['tarifa_id']);

        do {
            $codigo = strtoupper(Str::random(8));
        } while (Pago::where('codigo', $codigo)->exists());

        $pago = Pago::create([
            'bus_id' => $bus->id,
            'tarifa_id' => $tarifa->id,
            'cantidad' => $data['cantidad'],
            'monto' => $tarifa->precio * $data['cantidad'], // lo calcula el servidor
            'estado' => 'pendiente',
            'codigo' => $codigo,
        ]);

        return redirect()->route('pagos.simular', $pago);
    }

    // Pantalla de la pasarela simulada
    public function simular(Pago $pago)
    {
        if ($pago->estado !== 'pendiente') {
            return redirect()->route('pagos.comprobante', $pago);
        }

        $pago->load('bus', 'tarifa');

        return view('pagos.simular', compact('pago'));
    }

    // Aprobar o rechazar (simulado)
    public function resolver(Request $request, Pago $pago)
    {
        if ($pago->estado === 'pendiente') {
            $resultado = $request->validate([
                'resultado' => 'required|in:aprobar,rechazar',
            ])['resultado'];

            $pago->update([
                'estado' => $resultado === 'aprobar' ? 'pagado' : 'rechazado',
                'pagado_at' => $resultado === 'aprobar' ? now() : null,
            ]);
        }

        return redirect()->route('pagos.comprobante', $pago);
    }

    public function comprobante(Pago $pago)
    {
        $pago->load('bus', 'tarifa');

        return view('pagos.comprobante', compact('pago'));
    }
}
