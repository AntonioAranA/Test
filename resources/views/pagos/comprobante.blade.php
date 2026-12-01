@extends('layouts.public')

@section('titulo', 'Comprobante de pago')
@section('subtitulo', 'Bus ' . $pago->bus->patente)

@section('content')
<div class="max-w-md mx-auto space-y-4">

    @if ($pago->estado === 'pagado')
        <div class="rounded-xl bg-green-600 text-white p-5 text-center">
            <p class="text-3xl">✓</p>
            <p class="font-semibold text-lg">Pago aprobado</p>
            <p class="text-sm text-green-100">Se ha procesado el pago correctamente.</p>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 space-y-4">
            
            <p class="text-center text-2xl font-bold tracking-widest text-blue-900">{{ $pago->codigo }}</p>

            <div class="space-y-2 text-sm border-t pt-4">
                <div class="flex justify-between"><span class="text-slate-500">Recorrido</span><span class="font-medium">{{ $pago->tarifa->origen }} → {{ $pago->tarifa->destino }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Pasajes</span><span class="font-medium">{{ $pago->cantidad }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Total pagado</span><span class="font-medium">${{ number_format($pago->monto, 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Fecha</span><span class="font-medium">{{ $pago->pagado_at?->format('d-m-Y H:i') }}</span></div>
            </div>
        </div>

        <div>
            <a class="block w-full text-center font-semibold py-3 transition">
                Puedes cerrar esta ventana. Gracias por tu pago.
            </a>
        </div>

    @elseif ($pago->estado === 'rechazado')
        <div class="rounded-xl bg-red-600 text-white p-5 text-center">
            <p class="text-3xl">✕</p>
            <p class="font-semibold text-lg">Pago rechazado</p>
            <p class="text-sm text-red-100">No se realizó ningún cobro.</p>
        </div>
        <a href="{{ route('pagos.create', $pago->bus) }}"
           class="block w-full text-center bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3 rounded-lg shadow-sm transition">
            Intentar de nuevo
        </a>

    @else
        <div class="rounded-xl bg-amber-100 border border-amber-300 text-amber-900 p-5 text-center">
            Este pago aún está pendiente.
            <a href="{{ route('pagos.simular', $pago) }}" class="block mt-2 font-semibold underline">Continuar con el pago</a>
        </div>
    @endif
</div>
@endsection
