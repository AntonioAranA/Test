<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-slate-800">Inspecciones pre-viaje</h2>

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

    <div class="max-w-6xl mx-auto px-4 py-6 space-y-6">

        @include('admin._nav')

        {{-- Totales --}}
        <div class="grid grid-cols-3 gap-3 sm:gap-4">
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-xs sm:text-sm text-slate-500">Total</p>
                <p class="text-2xl sm:text-3xl font-bold text-blue-900">{{ $stats['total'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-xs sm:text-sm text-slate-500">Aprobadas</p>
                <p class="text-2xl sm:text-3xl font-bold text-green-600">{{ $stats['aprobadas'] }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-4">
                <p class="text-xs sm:text-sm text-slate-500">Rechazadas</p>
                <p class="text-2xl sm:text-3xl font-bold text-red-600">{{ $stats['rechazadas'] }}</p>
            </div>
        </div>

        {{-- Filtros --}}
        <form method="GET" class="flex flex-col sm:flex-row gap-2">
            <input name="q" value="{{ request('q') }}" placeholder="Buscar por patente, conductor o ruta"
                   class="flex-1 rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
            <select name="resultado" class="rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
                <option value="">Todos los resultados</option>
                <option value="APROBADO" @selected(request('resultado') === 'APROBADO')>Aprobado</option>
                <option value="RECHAZADO" @selected(request('resultado') === 'RECHAZADO')>Rechazado</option>
            </select>
            <button class="bg-blue-900 hover:bg-blue-800 text-white text-sm font-medium px-5 py-2 rounded-lg transition">
                Filtrar
            </button>
        </form>

        {{-- Móvil: tarjetas --}}
        <div class="space-y-3 md:hidden">
            @forelse ($inspections as $i)
                <a href="{{ route('admin.inspections.show', $i) }}"
                   class="block bg-white rounded-xl border border-slate-200 p-4 hover:border-blue-700 transition">
                    <div class="flex items-center justify-between">
                        <span class="font-semibold text-blue-900">{{ $i->patente }}</span>
                        <span class="text-xs font-semibold px-2 py-1 rounded-full {{ $i->resultado === 'APROBADO' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $i->resultado }}
                        </span>
                    </div>
                    <p class="text-sm text-slate-600 mt-1">{{ $i->origen_destino }}</p>
                    <p class="text-xs text-slate-400 mt-1">{{ $i->conductor_1 }} · {{ $i->fecha_hora->format('d-m-Y H:i') }}</p>
                    <p class="text-xs mt-2">
                        <span class="text-green-700">{{ $i->cumple }} cumple</span> ·
                        <span class="text-red-700">{{ $i->no_cumple }} no cumple</span> ·
                        <span class="text-slate-500">{{ $i->na }} N/A</span>
                    </p>
                </a>
            @empty
                <p class="text-center text-slate-500 py-8">No hay inspecciones.</p>
            @endforelse
        </div>

        {{-- Escritorio: tabla --}}
        <div class="hidden md:block bg-white rounded-xl border border-slate-200 overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-blue-900 text-white text-left">
                    <tr>
                        <th class="px-4 py-3 font-medium">Fecha</th>
                        <th class="px-4 py-3 font-medium">Patente</th>
                        <th class="px-4 py-3 font-medium">Conductor</th>
                        <th class="px-4 py-3 font-medium">Ruta</th>
                        <th class="px-4 py-3 font-medium text-center">Cumple</th>
                        <th class="px-4 py-3 font-medium text-center">No cumple</th>
                        <th class="px-4 py-3 font-medium text-center">N/A</th>
                        <th class="px-4 py-3 font-medium">Resultado</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($inspections as $i)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 whitespace-nowrap">{{ $i->fecha_hora->format('d-m-Y H:i') }}</td>
                            <td class="px-4 py-3 font-semibold text-blue-900">{{ $i->patente }}</td>
                            <td class="px-4 py-3">{{ $i->conductor_1 }}</td>
                            <td class="px-4 py-3">{{ $i->origen_destino }}</td>
                            <td class="px-4 py-3 text-center text-green-700">{{ $i->cumple }}</td>
                            <td class="px-4 py-3 text-center text-red-700">{{ $i->no_cumple }}</td>
                            <td class="px-4 py-3 text-center text-slate-500">{{ $i->na }}</td>
                            <td class="px-4 py-3">
                                <span class="text-xs font-semibold px-2 py-1 rounded-full {{ $i->resultado === 'APROBADO' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $i->resultado }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.inspections.show', $i) }}" class="text-blue-700 hover:underline font-medium">Ver</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="px-4 py-8 text-center text-slate-500">No hay inspecciones.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $inspections->links() }}
    </div>
</x-app-layout>
