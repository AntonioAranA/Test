@extends('layouts.public')

@section('content')
@php
    $input = 'w-full rounded-lg border-slate-300 shadow-sm text-sm focus:border-blue-700 focus:ring-blue-700';
    $label = 'block text-sm font-medium text-slate-700 mb-1';

    $campos = [
        ['fecha_hora', 'Fecha y hora', 'datetime-local', now()->format('Y-m-d\TH:i'), true],
        ['patente', 'Patente / N° bus', 'text', null, true],
        ['conductor_1', 'Conductor 1', 'text', null, true],
        ['conductor_2', 'Conductor 2 (opcional)', 'text', null, false],
        ['licencia_a3_vigente_hasta', 'Licencia A3 vigente hasta', 'date', null, false],
        ['origen_destino', 'Origen - Destino', 'text', null, true],
        ['kilometraje_inicial', 'Kilometraje inicial', 'number', null, true],
        ['horario_salida', 'Horario de salida', 'time', null, true],
    ];

    $opciones = [
        'cumple'    => ['Cumple',    'peer-checked:bg-green-600 peer-checked:border-green-600 peer-checked:text-white'],
        'no_cumple' => ['No cumple', 'peer-checked:bg-red-600 peer-checked:border-red-600 peer-checked:text-white'],
        'na'        => ['N/A',       'peer-checked:bg-slate-500 peer-checked:border-slate-500 peer-checked:text-white'],
    ];
@endphp

@if (session('ok'))
    <div class="mb-4 rounded-lg bg-green-100 border border-green-300 text-green-800 px-4 py-3 text-sm">
        {{ session('ok') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 rounded-lg bg-red-100 border border-red-300 text-red-800 px-4 py-3 text-sm">
        Hay campos sin completar o con errores. Revisa los que están marcados en rojo.
    </div>
@endif

<form method="POST" action="{{ route('inspections.store') }}" class="space-y-6">
    @csrf

    {{-- Datos generales --}}
    <section class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 sm:p-6">
        <h2 class="font-semibold text-blue-900 mb-4">Datos del viaje</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($campos as [$name, $text, $type, $default, $required])
                <div>
                    <label for="{{ $name }}" class="{{ $label }}">{{ $text }}</label>

                    @if ($name === 'origen_destino')
                        <select id="origen_destino" name="origen_destino" required class="{{ $input }}">
                            <option value="" disabled @selected(! old('origen_destino'))>Selecciona un recorrido</option>
                            @foreach ($recorridos as $r)
                                <option value="{{ $r }}" @selected(old('origen_destino') === $r)>{{ $r }}</option>
                            @endforeach
                        </select>

                        @if (empty($recorridos))
                            <p class="mt-1 text-xs text-amber-700">
                                No hay recorridos cargados. Agrégalos en Admin → Tarifas.
                            </p>
                        @endif
                    @else
                        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
                            value="{{ old($name, $default) }}"
                            @required($required)
                            @if ($type === 'number') min="0" inputmode="numeric" @endif
                            class="{{ $input }} {{ $name === 'patente' ? 'uppercase' : '' }}">
                    @endif

                    @error($name)
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach
        </div>
    </section>

    {{-- Secciones del checklist --}}
    @foreach ($secciones as $n => $seccion)
        <section class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <h2 class="bg-blue-900 text-white px-4 sm:px-6 py-3 font-semibold text-sm sm:text-base">
                <span class="text-orange-400">{{ $n }}.</span> {{ $seccion['titulo'] }}
            </h2>

            @foreach ($seccion['items'] as $codigo => [$nombre, $criterio])
                @php $key = str_replace('.', '_', $codigo); @endphp
                <div x-data="{ estado: '{{ old("items.$key.estado") }}' }"
                     :class="estado === 'no_cumple' ? 'bg-red-50' : ''"
                     class="px-4 sm:px-6 py-4 border-t border-slate-100 space-y-3 transition-colors">

                    <div>
                        <p class="font-medium text-sm sm:text-base">
                            <span class="text-slate-400">{{ $codigo }}</span> · {{ $nombre }}
                        </p>
                        <p class="text-xs sm:text-sm text-slate-500">{{ $criterio }}</p>
                    </div>

                    <div class="grid grid-cols-3 gap-2 sm:max-w-sm">
                        @foreach ($opciones as $valor => [$texto, $clases])
                            <label class="cursor-pointer">
                                <input type="radio" x-model="estado"
                                       name="items[{{ $key }}][estado]" value="{{ $valor }}"
                                       class="peer sr-only" required>
                                <span class="block text-center rounded-lg border border-slate-300 bg-white px-2 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50 peer-focus-visible:ring-2 peer-focus-visible:ring-blue-700 {{ $clases }} transition">
                                    {{ $texto }}
                                </span>
                            </label>
                        @endforeach
                    </div>

                    @error("items.$key.estado")
                        <p class="text-xs text-red-600">Selecciona un estado.</p>
                    @enderror

                    <div x-show="estado === 'no_cumple'" x-cloak x-transition>
                        <input type="text" name="items[{{ $key }}][observacion]"
                               value="{{ old("items.$key.observacion") }}"
                               placeholder="Describe el problema (obligatorio)"
                               :required="estado === 'no_cumple'"
                               class="{{ $input }} border-red-300">
                        @error("items.$key.observacion")
                            <p class="mt-1 text-xs text-red-600">Describe el problema encontrado.</p>
                        @enderror
                    </div>
                </div>
            @endforeach
        </section>
    @endforeach

    {{-- Cierre --}}
    <section class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 sm:p-6 space-y-4">
        <div>
            <label for="observaciones" class="{{ $label }}">Observaciones generales y novedades en ruta / terminal</label>
            <textarea id="observaciones" name="observaciones" rows="3" class="{{ $input }}">{{ old('observaciones') }}</textarea>
        </div>
    </section>

    <button class="w-full sm:w-auto bg-orange-500 hover:bg-orange-600 text-white font-semibold px-8 py-3 rounded-lg shadow-sm transition">
        Registrar inspección
    </button>
</form>
@endsection
