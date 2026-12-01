<?php

namespace App\Http\Controllers;

use App\Models\ChecklistSection;
use App\Models\Inspection;
use App\Models\Tarifa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Models\Bus;

class InspectionController extends Controller
{
    private function recorridos(): array
    {
        return Tarifa::where('activa', true)
            ->orderBy('origen')
            ->orderBy('destino')
            ->get()
            ->map(fn ($t) => "{$t->origen} - {$t->destino}")
            ->all();
    }

    public function create()
    {
        return view('inspections.create', [
            'secciones' => ChecklistSection::paraFormulario(),
            'recorridos' => $this->recorridos(), // CAMBIO
        ]);
    }

    public function store(Request $request)
    {
        $request->merge(['patente' => strtoupper(trim((string) $request->patente))]);

        $secciones = ChecklistSection::paraFormulario();

        // catálogo: código => datos para la copia
        $catalogo = [];
        foreach ($secciones as $n => $s) {
            foreach ($s['items'] as $cod => [$nombre, $criterio]) {
                $catalogo[$cod] = [
                    'seccion' => "Sección $n: {$s['titulo']}",
                    'nombre' => $nombre,
                    'criterio' => $criterio,
                ];
            }
        }
        $codigos = array_keys($catalogo);

        $rules = [
            'fecha_hora' => 'required|date',
            'patente' => 'required|string|max:10',
            'conductor_1' => 'required|string|max:100',
            'conductor_2' => 'nullable|string|max:100',
            'licencia_a3_vigente_hasta' => 'nullable|date',
            // CAMBIO: solo se acepta un recorrido que exista en la lista
            'origen_destino' => ['required', 'string', 'max:150', Rule::in($this->recorridos())],
            'kilometraje_inicial' => 'required|integer|min:0',
            'horario_salida' => 'required',
            'observaciones' => 'nullable|string',
        ];

        foreach ($codigos as $c) {
            $k = str_replace('.', '_', $c); // 1.1 -> 1_1
            $rules["items.$k.estado"] = 'required|in:cumple,no_cumple,na';
            $rules["items.$k.observacion"] = "nullable|string|max:255|required_if:items.$k.estado,no_cumple";
        }

        // CAMBIO: mensaje en español para el select
        $data = $request->validate($rules, [
            'origen_destino.in' => 'Selecciona un recorrido de la lista.',
        ]);

        $estados = collect($data['items'])->pluck('estado')->countBy();
        $noCumple = $estados->get('no_cumple', 0);

        DB::transaction(function () use ($data, $estados, $noCumple, $catalogo) {
            Bus::firstOrCreate(['patente' => $data['patente']]);
            $inspection = Inspection::create([
                ...collect($data)->except('items')->all(),
                'cumple' => $estados->get('cumple', 0),
                'no_cumple' => $noCumple,
                'na' => $estados->get('na', 0),
                'resultado' => $noCumple === 0 ? 'APROBADO' : 'RECHAZADO',
            ]);

            foreach ($data['items'] as $key => $item) {
                $codigo = str_replace('_', '.', $key); // 1_1 -> 1.1

                $inspection->items()->create([
                    'codigo' => $codigo,
                    'seccion' => $catalogo[$codigo]['seccion'],
                    'nombre' => $catalogo[$codigo]['nombre'],
                    'criterio' => $catalogo[$codigo]['criterio'],
                    'estado' => $item['estado'],
                    'observacion' => $item['observacion'] ?? null,
                ]);
            }
        });

        return redirect()->route('inspections.create')->with('ok', 'Inspección registrada correctamente.');
    }
}
