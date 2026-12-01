<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bus;
use App\Models\Pago;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    public function index(Request $request)
    {
        $base = Pago::query()
            ->when($request->bus_id, fn ($q, $v) => $q->where('bus_id', $v))
            ->when($request->estado, fn ($q, $v) => $q->where('estado', $v))
            ->when($request->desde, fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($request->hasta, fn ($q, $v) => $q->whereDate('created_at', '<=', $v));

        $stats = [
            'recaudado' => (clone $base)->where('estado', 'pagado')->sum('monto'),
            'pagados' => (clone $base)->where('estado', 'pagado')->count(),
            'rechazados' => (clone $base)->where('estado', 'rechazado')->count(),
            'pendientes' => (clone $base)->where('estado', 'pendiente')->count(),
        ];

        $pagos = (clone $base)->with(['bus', 'tarifa'])->latest()->paginate(15)->withQueryString();
        $buses = Bus::orderBy('patente')->get();

        return view('admin.pagos.index', compact('pagos', 'stats', 'buses'));
    }
}
