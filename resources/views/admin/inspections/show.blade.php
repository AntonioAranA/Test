<x-app-layout>
    @php
        $items = $inspection->items->keyBy('codigo');
        $estados = [
            'cumple'    => ['Cumple',    'bg-green-100 text-green-800'],
            'no_cumple' => ['No cumple', 'bg-red-100 text-red-800'],
            'na'        => ['N/A',       'bg-gray-100 text-gray-700'],
        ];
    @endphp

    <div class="max-w-5xl mx-auto p-6 space-y-6">

        <div class="flex items-center justify-between">
            <a href="{{ route('admin.inspections.index') }}" class="text-sm text-blue-700 hover:underline">
                ← Volver al listado
            </a>
            <span class="px-3 py-1 rounded font-semibold {{ $inspection->resultado === 'APROBADO' ? 'bg-green-600 text-white' : 'bg-red-600 text-white' }}">
                {{ $inspection->resultado }}
            </span>
        </div>

        {{-- Cabecera --}}
        <div class="border rounded grid md:grid-cols-2 text-sm">
            @foreach ([
                'fecha_hora'       => $inspection->fecha_hora->format('d-m-Y H:i'),
                'patente'   => $inspection->patente,
                'conductor_1'        => $inspection->conductor_1,
                'licencia_a3_vigente_hasta'  => $inspection->licencia_a3_vigente_hasta?->format('d-m-Y') ?? '—',
                'conductor_2'        => $inspection->conductor_2 ?? '—',
                'kilometraje_inicial'=> number_format($inspection->kilometraje_inicial, 0, ',', '.') . ' km',
                'Origen - Destino'   => $inspection->origen_destino,
                'Horario de salida'  => $inspection->horario_salida,
            ] as $label => $valor)
                <div class="flex border-b md:odd:border-r">
                    <span class="w-40 bg-gray-50 px-3 py-2 font-medium">{{ $label }}</span>
                    <span class="px-3 py-2">{{ $valor }}</span>
                </div>
            @endforeach
        </div>

        {{-- Resumen --}}
        <div class="flex gap-6 text-sm border rounded px-4 py-3 bg-gray-50">
            <span><strong>Cumple:</strong> {{ $inspection->cumple }}</span>
            <span><strong>No cumple:</strong> {{ $inspection->no_cumple }}</span>
            <span><strong>N/A:</strong> {{ $inspection->na }}</span>
        </div>

        {{-- Secciones --}}
        @foreach ($inspection->items->groupBy('seccion') as $titulo => $items)
            <section class="border rounded overflow-hidden">
                <h2 class="bg-blue-900 text-white px-4 py-2 font-semibold">{{ $titulo }}</h2>

                @foreach ($items as $item)
                    @php [$label, $clase] = $estados[$item->estado] ?? ['Sin dato', 'bg-gray-100 text-gray-500']; @endphp
                    <div class="p-4 border-t grid md:grid-cols-3 gap-3 text-sm {{ $item->estado === 'no_cumple' ? 'bg-red-50' : '' }}">
                        <div>
                            <p class="font-medium">{{ $item->codigo }} · {{ $item->nombre }}</p>
                            <p class="text-gray-500">{{ $item->criterio }}</p>
                        </div>
                        <div>
                            <span class="px-2 py-1 rounded text-xs font-semibold {{ $clase }}">{{ $label }}</span>
                        </div>
                        <div class="text-gray-700">{{ $item->observacion ?? '—' }}</div>
                    </div>
                @endforeach
            </section>
        @endforeach

        {{-- Observaciones y firma --}}
        <div class="border rounded p-4 text-sm space-y-2">
            <p class="font-semibold">Observaciones generales y novedades</p>
            <p class="whitespace-pre-line text-gray-700">{{ $inspection->observaciones ?: 'Sin observaciones.' }}</p>
        </div>
    </div>
</x-app-layout>
