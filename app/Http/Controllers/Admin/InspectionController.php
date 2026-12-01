<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Inspection;

class InspectionController extends Controller
{
    public function index(Request $request)
    {
        $inspections = Inspection::query()
            ->when($request->q, fn ($q, $v) => $q->where(fn ($w) => $w
                ->where('patente', 'like', "%$v%")
                ->orWhere('conductor_1', 'like', "%$v%")
                ->orWhere('origen_destino', 'like', "%$v%")))
            ->when($request->resultado, fn ($q, $v) => $q->where('resultado', $v))
            ->latest('fecha_hora')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total' => Inspection::count(),
            'aprobadas' => Inspection::where('resultado', 'APROBADO')->count(),
            'rechazadas' => Inspection::where('resultado', 'RECHAZADO')->count(),
        ];

        return view('admin.inspections.index', compact('inspections', 'stats'));
    }

    public function show(Inspection $inspection)
    {
        $inspection->load('items');
        return view('admin.inspections.show', [
            'inspection' => $inspection,
            'secciones' => config('checklist.secciones'),
        ]);
    }
}
