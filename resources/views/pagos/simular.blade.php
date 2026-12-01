@extends('layouts.public')

@section('titulo', 'Pasarela de pago')
@section('subtitulo', 'Simulación · no se cobra dinero real')

@section('content')
<div class="max-w-md mx-auto space-y-4">

    <div class="rounded-lg bg-amber-100 border border-amber-300 text-amber-900 text-sm px-4 py-3">
        Modo demostración: esta pantalla simula una pasarela de pago. No se ingresan ni se cobran datos reales.
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 space-y-3 text-sm">
        <div class="flex justify-between"><span class="text-slate-500">Bus</span><span class="font-medium">{{ $pago->bus->patente }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">Recorrido</span><span class="font-medium">{{ $pago->tarifa->origen }} → {{ $pago->tarifa->destino }}</span></div>
        <div class="flex justify-between"><span class="text-slate-500">Pasajes</span><span class="font-medium">{{ $pago->cantidad }}</span></div>
        <div class="flex justify-between border-t pt-3 text-base">
            <span class="font-semibold">Total</span>
            <span class="font-bold text-blue-900">${{ number_format($pago->monto, 0, ',', '.') }}</span>
        </div>
    </div>

    <form x-data="{ cargando: false, resultado: '' }" x-ref="f" method="POST"
          action="{{ route('pagos.resolver', $pago) }}">
        @csrf
        <input type="hidden" name="resultado" x-model="resultado">

        <div x-show="cargando" x-cloak class="text-center py-6 text-slate-600">
            <div class="mx-auto mb-3 w-8 h-8 border-4 border-slate-300 border-t-blue-900 rounded-full animate-spin"></div>
            Procesando pago...
        </div>

        <div x-show="!cargando" class="grid grid-cols-2 gap-3">
            <button type="button"
                    @click="resultado = 'rechazar'; cargando = true; setTimeout(() => $refs.f.submit(), 1500)"
                    class="py-3 rounded-lg border border-red-300 text-red-700 font-medium hover:bg-red-50 transition">
                Rechazar
            </button>
            <button type="button"
                    @click="resultado = 'aprobar'; cargando = true; setTimeout(() => $refs.f.submit(), 1500)"
                    class="py-3 rounded-lg bg-green-600 hover:bg-green-700 text-white font-semibold shadow-sm transition">
                Pagar ahora
            </button>
        </div>
    </form>
</div>
@endsection
