<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-slate-800">Buses y códigos QR</h2>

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

    <div class="max-w-4xl mx-auto px-4 py-6 space-y-6">
        @include('admin._nav')

        @if (session('ok'))
            <div class="rounded-lg bg-green-100 border border-green-300 text-green-800 px-4 py-3 text-sm">{{ session('ok') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.buses.store') }}"
              class="bg-white rounded-xl border border-slate-200 p-4 flex flex-col sm:flex-row gap-2">
            @csrf
            <input name="patente" value="{{ old('patente') }}" placeholder="Patente (ej: ABCD12)" required
                   class="flex-1 rounded-lg border-slate-300 text-sm uppercase focus:border-blue-700 focus:ring-blue-700">
            <button class="bg-blue-900 hover:bg-blue-800 text-white text-sm font-medium px-5 py-2 rounded-lg transition">
                Agregar bus
            </button>
        </form>
        @error('patente')
            <p class="text-sm text-red-600">{{ $message }}</p>
        @enderror

        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden divide-y divide-slate-100">
            @forelse ($buses as $b)
                <div class="px-4 py-3 flex flex-col sm:flex-row sm:items-center gap-3 {{ $b->activo ? '' : 'bg-slate-50' }}">
                    <div class="flex-1 {{ $b->activo ? '' : 'opacity-50' }}">
                        <p class="font-semibold text-blue-900">{{ $b->patente }}</p>
                        <p class="text-xs text-slate-500">{{ $b->pagos_count }} pagos aprobados</p>
                    </div>

                    <div class="flex items-center gap-3 text-sm">
                        <a href="{{ route('admin.buses.show', $b) }}" class="text-blue-700 hover:underline font-medium">Ver QR</a>

                        <form method="POST" action="{{ route('admin.buses.toggle', $b) }}">
                            @csrf @method('PATCH')
                            <button class="{{ $b->activo ? 'text-red-600' : 'text-green-700' }} hover:underline font-medium">
                                {{ $b->activo ? 'Desactivar' : 'Activar' }}
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="px-4 py-8 text-center text-slate-500">Aún no hay buses.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
