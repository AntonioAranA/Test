<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800">
            {{ $item ? 'Editar pregunta ' . $item->codigo : 'Nueva pregunta' }}
        </h2>
    </x-slot>

    @php $input = 'w-full rounded-lg border-slate-300 shadow-sm text-sm focus:border-blue-700 focus:ring-blue-700'; @endphp

    <div class="max-w-2xl mx-auto px-4 py-6">
        <form method="POST"
              action="{{ $item ? route('admin.checklist.update', $item) : route('admin.checklist.store') }}"
              class="bg-white rounded-xl border border-slate-200 p-4 sm:p-6 space-y-4">
            @csrf
            @if ($item) @method('PUT') @endif

            @if ($item)
                <p class="text-sm text-slate-500">
                    Sección {{ $item->section->numero }}: {{ $item->section->titulo }}
                </p>
            @else
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Sección</label>
                    <select name="checklist_section_id" class="{{ $input }}" required>
                        @foreach ($secciones as $s)
                            <option value="{{ $s->id }}" @selected(old('checklist_section_id') == $s->id)>
                                {{ $s->numero }}. {{ $s->titulo }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nombre del ítem</label>
                <input name="nombre" value="{{ old('nombre', $item?->nombre) }}" class="{{ $input }}" required>
                @error('nombre') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Observación</label>
                <textarea name="criterio" rows="3" class="{{ $input }}">{{ old('criterio', $item?->criterio) }}</textarea>
                @error('criterio') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3">
                <button class="bg-blue-900 hover:bg-blue-800 text-white font-medium px-6 py-2 rounded-lg transition">
                    Guardar
                </button>
                <a href="{{ route('admin.checklist.index') }}"
                   class="px-6 py-2 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-50 transition">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
