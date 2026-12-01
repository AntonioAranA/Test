<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Afiche QR {{ $bus->patente }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @page { size: A4 portrait; margin: 10mm; }
        @media print { .no-print { display: none !important; } body { background: #fff; } }
    </style>
</head>
<body class="bg-slate-200 min-h-screen py-6 print:py-0">

    <div class="no-print max-w-xl mx-auto mb-4 flex gap-3 px-4">
        <button onclick="window.print()"
                class="flex-1 bg-orange-500 hover:bg-orange-600 text-white font-medium py-2 rounded-lg transition">
            Imprimir
        </button>
        <a href="{{ route('admin.buses.show', $bus) }}"
           class="flex-1 text-center border border-slate-400 text-slate-700 hover:bg-white font-medium py-2 rounded-lg transition">
            Volver
        </a>
    </div>

    <div class="max-w-xl mx-auto bg-white border-8 border-blue-900 rounded-2xl p-8 sm:p-10 text-center space-y-8">
        <div>
            <p class="text-orange-500 font-bold tracking-widest text-sm">PAGO CON QR</p>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-blue-900 mt-2 leading-tight">
                Paga tu pasaje<br>desde el celular
            </h1>
        </div>

        <div class="flex justify-center">
            {!! \App\Support\Qr::svg($url, 340) !!}
        </div>

        <p class="text-3xl font-bold text-blue-900 tracking-wider">{{ $bus->patente }}</p>

        <ol class="text-left text-lg space-y-2 max-w-sm mx-auto">
            <li><span class="font-bold text-orange-500">1.</span> Abre la cámara de tu celular</li>
            <li><span class="font-bold text-orange-500">2.</span> Apunta al código QR</li>
            <li><span class="font-bold text-orange-500">3.</span> Elige tu recorrido y paga</li>
            <li><span class="font-bold text-orange-500">4.</span> Muestra tu comprobante al conductor</li>
        </ol>

        <p class="text-xs text-slate-400">Demostración · pago simulado</p>
    </div>
</body>
</html>
