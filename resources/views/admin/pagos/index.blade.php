<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-slate-800">Pagos por QR</h2>

            <a href="{{ route('inspections.create') }}"
            class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white text-sm font-medium px-4 py-2 rounded-lg shadow-sm transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span class="hidden sm:inline">Volver al formulario</span>
                <span class="sm:hidden">Formulario</span>
            </a>
        </div>

    </x-slot>

    @php
        $badge = [
            'pagado'    => 'bg-green-100 text-green-800',
            'rechazado' => 'bg-red-100 text-red-800',
            'pendiente' => 'bg-amber-100 text-amber-800',
        ];
    @endphp

    <div class="max-w-6xl mx-auto px-4 py-6 space-y-6">
        @include('admin._nav')

        {{-- Totales --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-xs sm:text-sm text-slate-500">Recaudado</p>
                <p class="text-2xl sm:text-3xl font-bold text-blue-900">${{ number_format($stats['recaudado'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-xs sm:text-sm text-slate-500">Aprobados</p>
                <p class="text-2xl sm:text-3xl font-bold text-green-600">{{ $stats['pagados'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-xs sm:text-sm text-slate-500">Rechazados</p>
                <p class="text-2xl sm:text-3xl font-bold text-red-600">{{ $stats['rechazados'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-xs sm:text-sm text-slate-500">Pendientes</p>
                <p class="text-2xl sm:text-3xl font-bold text-amber-600">{{ $stats['pendientes'] }}</p>
            </div>
        </div>

        {{-- Filtros --}}
        <form method="GET" class="bg-white rounded-xl border border-slate-200 p-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end">

                {{-- Estado --}}
                <div>
                    <label for="estado" class="block text-sm font-medium text-slate-600 mb-1">
                        Estado
                    </label>
                    <select id="estado" name="estado"
                        class="w-full h-10 rounded-lg border-slate-300 bg-white text-sm focus:border-blue-700 focus:ring-blue-700">
                        <option value="">Todos los estados</option>
                        @foreach (['pagado' => 'Pagado', 'rechazado' => 'Rechazado', 'pendiente' => 'Pendiente'] as $v => $l)
                            <option value="{{ $v }}" @selected(request('estado') === $v)>
                                {{ $l }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Desde --}}
                <div>
                    <label for="desde" class="block text-sm font-medium text-slate-600 mb-1">
                        Desde
                    </label>
                    <input id="desde" type="date" name="desde"
                        value="{{ request('desde') }}"
                        class="w-full h-10 appearance-none rounded-lg border-slate-300 bg-white text-sm text-slate-700 focus:border-blue-700 focus:ring-blue-700">
                </div>

                {{-- Hasta --}}
                <div>
                    <label for="hasta" class="block text-sm font-medium text-slate-600 mb-1">
                        Hasta
                    </label>
                    <input id="hasta" type="date" name="hasta"
                        value="{{ request('hasta') }}"
                        class="w-full h-10 appearance-none rounded-lg border-slate-300 bg-white text-sm text-slate-700 focus:border-blue-700 focus:ring-blue-700">
                </div>

                {{-- Botones --}}
                <div class="flex items-end gap-2">
                    <button type="submit"
                        class="flex-1 h-10 inline-flex items-center justify-center px-4 bg-blue-900 hover:bg-blue-800 text-white text-sm font-medium rounded-lg transition">
                        Filtrar
                    </button>

                    <a href="{{ route('admin.pagos.index') }}"
                        class="flex-1 h-10 inline-flex items-center justify-center px-4 rounded-lg border border-slate-300 text-slate-600 text-sm hover:bg-slate-50 transition">
                        Limpiar
                    </a>
                </div>

            </div>
        </form>


        {{-- Tabla --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
            <table class="w-full text-sm min-w-[640px]">
                <thead class="bg-blue-900 text-white text-left">
                    <tr>
                        <th class="px-4 py-3 font-medium">Fecha</th>
                        <th class="px-4 py-3 font-medium">Código</th>
                        <th class="px-4 py-3 font-medium">Bus</th>
                        <th class="px-4 py-3 font-medium">Recorrido</th>
                        <th class="px-4 py-3 font-medium text-center">Pasajes</th>
                        <th class="px-4 py-3 font-medium text-right">Monto</th>
                        <th class="px-4 py-3 font-medium">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($pagos as $p)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 whitespace-nowrap">{{ $p->created_at->format('d-m-Y H:i') }}</td>
                            <td class="px-4 py-3 font-mono text-xs">
                                <a href="{{ route('pagos.comprobante', $p) }}" target="_blank" class="text-blue-700 hover:underline">{{ $p->codigo }}</a>
                            </td>
                            <td class="px-4 py-3 font-semibold text-blue-900">{{ $p->bus->patente }}</td>
                            <td class="px-4 py-3">{{ $p->tarifa->origen }} → {{ $p->tarifa->destino }}</td>
                            <td class="px-4 py-3 text-center">{{ $p->cantidad }}</td>
                            <td class="px-4 py-3 text-right">${{ number_format($p->monto, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                <span class="text-xs font-semibold px-2 py-1 rounded-full {{ $badge[$p->estado] ?? '' }}">{{ ucfirst($p->estado) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">No hay pagos.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $pagos->links() }}
    </div>
</x-app-layout>
