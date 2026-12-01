<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-slate-800">Tarifas por recorrido</h2>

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

        {{-- Agregar nuevo recorrido --}}
        <form method="POST" action="{{ route('admin.tarifas.store') }}"
              class="bg-white rounded-xl border border-slate-200 p-4 grid gap-2 sm:grid-cols-4">
            @csrf
            <input name="origen" list="lugares" value="{{ old('origen') }}" placeholder="Origen" required
                   class="rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
            <input name="destino" list="lugares" value="{{ old('destino') }}" placeholder="Destino" required
                   class="rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
            <input name="precio" type="number" min="0" value="{{ old('precio') }}" placeholder="Precio ($)" required
                   class="rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">

            <button class="bg-blue-900 hover:bg-blue-800 text-white text-sm font-medium px-5 py-2 rounded-lg transition">
                Agregar
            </button>

            <datalist id="lugares">
                @foreach ($tarifas->pluck('origen')->merge($tarifas->pluck('destino'))->unique()->sort() as $lugar)
                    <option value="{{ $lugar }}">
                @endforeach
            </datalist>
        </form>

        @if ($errors->any())
            <p class="text-sm text-red-600">{{ $errors->first() }}</p>
        @endif

        {{-- Lista de recorridos --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden divide-y divide-slate-100">
            @forelse ($tarifas as $t)
                <div class="px-4 py-3 flex flex-col sm:flex-row sm:items-center gap-3 {{ $t->activa ? '' : 'bg-slate-50' }}">
                    <div class="flex-1 {{ $t->activa ? '' : 'opacity-50' }}">
                        <p class="font-medium text-sm">{{ $t->origen }} → {{ $t->destino }}</p>
                        @unless ($t->activa)
                            <span class="text-xs bg-slate-200 text-slate-600 px-2 py-0.5 rounded-full">Desactivada</span>
                        @endunless
                    </div>

                    <form method="POST" action="{{ route('admin.tarifas.update', $t) }}" class="flex items-center gap-2">
                        @csrf @method('PUT')
                        <span class="text-sm text-slate-500">$</span>
                        <input type="number" name="precio" min="0" value="{{ $t->precio }}"
                               class="w-28 rounded-lg border-slate-300 text-sm focus:border-blue-700 focus:ring-blue-700">
                        <button class="text-blue-700 hover:underline text-sm font-medium">Guardar</button>
                    </form>

                    <form method="POST" action="{{ route('admin.tarifas.toggle', $t) }}">
                        @csrf @method('PATCH')
                        <button class="{{ $t->activa ? 'text-red-600' : 'text-green-700' }} hover:underline text-sm font-medium">
                            {{ $t->activa ? 'Desactivar' : 'Activar' }}
                        </button>
                    </form>
                </div>
            @empty
                <p class="px-4 py-8 text-center text-slate-500">Aún no hay tarifas.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
