<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checklist de inspección pre-viaje</title>
    <style>[x-cloak]{display:none !important}</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <header class="bg-blue-900 text-white">
        <div class="max-w-4xl mx-auto px-4 py-5 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-lg sm:text-2xl font-bold leading-tight">@yield('titulo', 'Checklist de inspección pre-viaje')</h1>
                <p class="text-blue-200 text-xs sm:text-sm">@yield('subtitulo', 'Transporte interurbano de pasajeros')</p>
            </div>
            <a href="{{ route('admin.inspections.index') }}"
               class="shrink-0 text-xs sm:text-sm border border-blue-300 rounded-lg px-3 py-1.5 hover:bg-blue-800 transition">
                Admin
            </a>
        </div>
        <div class="h-1.5 bg-orange-500"></div>
    </header>

    <main class="max-w-4xl mx-auto px-4 py-6">
        @yield('content')
    </main>
</body>
</html>
