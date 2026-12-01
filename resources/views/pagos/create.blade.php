@extends('layouts.public')

@section('titulo', 'Pago de pasaje')
@section('subtitulo', 'Bus ' . $bus->patente)

@section('content')
<div class="max-w-md mx-auto"
     x-data="{ precios: @js($tarifas->pluck('precio', 'id')), tarifa: '{{ old('tarifa_id') }}', cantidad: 1 }">
    <form method="POST" action="{{ route('pagos.store', $bus) }}" class="space-y-4">
        @csrf

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 sm:p-5">
            <label for="tarifa_id" class="block font-semibold text-blue-900 mb-2">Recorrido</label>

            <select id="tarifa_id" name="tarifa_id" x-model="tarifa" required
                    class="w-full rounded-lg border-slate-300 shadow-sm text-sm focus:border-blue-700 focus:ring-blue-700">
                <option value="" disabled>Selecciona un recorrido</option>
                @foreach ($tarifas as $t)
                    <option value="{{ $t->id }}">
                        {{ $t->origen }} → {{ $t->destino }} · ${{ number_format($t->precio, 0, ',', '.') }}
                    </option>
                @endforeach
            </select>

            @error('tarifa_id')
                <p class="mt-2 text-xs text-red-600">Selecciona un recorrido.</p>
            @enderror
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 sm:p-5 flex items-center justify-between">
            <span class="text-sm font-medium text-slate-700">Pasajes</span>
            <div class="flex items-center gap-3">
                <button type="button" @click="cantidad = Math.max(1, cantidad - 1)"
                        class="w-9 h-9 rounded-full border border-slate-300 text-lg leading-none hover:bg-slate-50">−</button>
                <input type="hidden" name="cantidad" :value="cantidad">
                <span class="w-6 text-center font-semibold" x-text="cantidad"></span>
                <button type="button" @click="cantidad = Math.min(5, cantidad + 1)"
                        class="w-9 h-9 rounded-full border border-slate-300 text-lg leading-none hover:bg-slate-50">+</button>
            </div>
        </div>

        <div class="bg-blue-900 text-white rounded-xl p-4 sm:p-5 flex items-center justify-between">
            <span>Total a pagar</span>
            <span class="text-2xl font-bold"
                  x-text="'$' + ((precios[tarifa] ?? 0) * cantidad).toLocaleString('es-CL')"></span>
        </div>

        <button class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3 rounded-lg shadow-sm transition">
            Ir a pagar
        </button>
    </form>
</div>
@endsection
