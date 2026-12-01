<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.buses.index') }}" title="Volver a los buses"
               class="inline-flex items-center justify-center w-10 h-10 shrink-0 rounded-full bg-blue-900 text-white hover:bg-blue-800 shadow-sm transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <h2 class="font-semibold text-xl text-slate-800">QR del bus {{ $bus->patente }}</h2>
        </div>
    </x-slot>

    <div class="max-w-md mx-auto px-4 py-6 space-y-4">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 text-center space-y-3">
            <p class="text-sm text-slate-500">Escanea para pagar tu pasaje</p>
            <div class="flex justify-center">{!! \App\Support\Qr::svg($url, 260) !!}</div>
            <p class="text-2xl font-bold text-blue-900">{{ $bus->patente }}</p>
            <p class="text-xs text-slate-400 break-all">{{ $url }}</p>
        </div>

        <form method="GET" class="bg-white rounded-xl border border-slate-200 p-4 space-y-2 print:hidden">
            <label class="block text-sm font-medium text-slate-700">Dirección base del sitio</label>
            <input name="base" value="{{ $base }}"
                   class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
            <p class="text-xs text-slate-500">
                Si abres el admin como <code>localhost</code>, el celular no podrá abrir el QR.
                Entra al admin con la IP de tu PC (por ejemplo <code>http://192.168.1.15:8000</code>)
                o con la URL del túnel, y el QR quedará bien.
            </p>
            <button class="bg-blue-900 hover:bg-blue-800 text-white text-sm font-medium px-5 py-2 rounded-lg transition">
                Actualizar QR
            </button>
        </form>

        <div class="flex gap-3 print:hidden">
            <a href="{{ route('admin.buses.afiche', ['bus' => $bus, 'base' => $base]) }}" target="_blank"
            class="flex-1 text-center bg-orange-500 hover:bg-orange-600 text-white font-medium py-2 rounded-lg transition">
                Abrir afiche para imprimir
            </a>
            <a href="{{ $url }}" target="_blank"
            class="flex-1 text-center border border-slate-300 text-slate-700 hover:bg-slate-50 font-medium py-2 rounded-lg transition">
                Probar enlace
            </a>
        </div>
    </div>
</x-app-layout>
