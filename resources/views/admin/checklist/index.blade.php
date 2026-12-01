<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="font-semibold text-xl text-slate-800">Preguntas del checklist</h2>

            <div class="flex items-center gap-2">
                <a href="{{ route('inspections.create') }}"
                class="inline-flex flex-1 sm:flex-none items-center justify-center gap-2 whitespace-nowrap bg-orange-500 hover:bg-orange-600 text-white text-sm font-medium px-4 py-2 rounded-lg shadow-sm transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span class="hidden sm:inline">Volver al formulario</span>
                    <span class="sm:hidden">Formulario</span>
                </a>

                <a href="{{ route('admin.checklist.create') }}"
                class="inline-flex flex-1 sm:flex-none items-center justify-center whitespace-nowrap bg-orange-500 hover:bg-orange-600 text-white text-sm font-medium px-4 py-2 rounded-lg shadow-sm transition">
                    + Nueva pregunta
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-5xl mx-auto px-4 py-6 space-y-6">

        @include('admin._nav')

        @if (session('ok'))
            <div class="rounded-lg bg-green-100 border border-green-300 text-green-800 px-4 py-3 text-sm">
                {{ session('ok') }}
            </div>
        @endif

        @foreach ($secciones as $s)
            <section class="bg-white rounded-xl border border-slate-200 overflow-hidden">
                <h3 class="bg-blue-900 text-white px-4 py-2 font-semibold text-sm sm:text-base">
                    Sección {{ $s->numero }}: {{ $s->titulo }}
                </h3>

                @foreach ($s->items as $item)
                    <div class="px-4 py-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center gap-3 {{ $item->activo ? '' : 'bg-slate-50' }}">
                        <div class="flex-1 {{ $item->activo ? '' : 'opacity-50' }}">
                            <p class="font-medium text-sm">
                                <span class="text-slate-400">{{ $item->codigo }}</span> · {{ $item->nombre }}
                                @unless ($item->activo)
                                    <span class="ml-2 text-xs bg-slate-200 text-slate-600 px-2 py-0.5 rounded-full">Desactivada</span>
                                @endunless
                            </p>
                            <p class="text-xs text-slate-500">{{ $item->criterio }}</p>
                        </div>

                        <div class="flex items-center gap-3 text-sm">
                            <a href="{{ route('admin.checklist.edit', $item) }}" class="text-blue-700 hover:underline font-medium">Editar</a>

                            <form method="POST" action="{{ route('admin.checklist.toggle', $item) }}">
                                @csrf @method('PATCH')
                                <button class="{{ $item->activo ? 'text-red-600' : 'text-green-700' }} hover:underline font-medium">
                                    {{ $item->activo ? 'Desactivar' : 'Activar' }}
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </section>
        @endforeach
    </div>
</x-app-layout>
