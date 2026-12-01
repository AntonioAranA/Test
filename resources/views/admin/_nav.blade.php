@php
    $links = [
        ['admin.inspections.*', 'admin.inspections.index', 'Inspecciones'],
        ['admin.checklist.*',   'admin.checklist.index',   'Preguntas'],
        ['admin.buses.*',       'admin.buses.index',       'Buses y QR'],
        ['admin.tarifas.*',     'admin.tarifas.index',     'Tarifas'],
        ['admin.pagos.*',       'admin.pagos.index',       'Pagos'],
    ];
@endphp

<nav class="flex flex-wrap gap-2">
    @foreach ($links as [$patron, $ruta, $texto])
        <a href="{{ route($ruta) }}"
           class="px-4 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs($patron) ? 'bg-blue-900 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
            {{ $texto }}
        </a>
    @endforeach
</nav>
