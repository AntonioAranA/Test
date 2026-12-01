<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChecklistItem;
use App\Models\ChecklistSection;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChecklistItemController extends Controller
{
    public function index()
    {
        $secciones = ChecklistSection::with('items')->orderBy('numero')->get();
        return view('admin.checklist.index', compact('secciones'));
    }

    public function create()
    {
        return view('admin.checklist.form', [
            'item' => null,
            'secciones' => ChecklistSection::orderBy('numero')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'checklist_section_id' => 'required|exists:checklist_sections,id',
            'nombre' => 'required|string|max:100',
            'criterio' => 'nullable|string|max:300',
        ]);

        $section = ChecklistSection::findOrFail($data['checklist_section_id']);

        $ultimo = $section->items->map(fn ($i) => (int) Str::after($i->codigo, '.'))->max() ?? 0;

        $section->items()->create([
            ...$data,
            'codigo' => $section->numero . '.' . ($ultimo + 1),
            'orden' => ($section->items->max('orden') ?? 0) + 1,
        ]);

        return redirect()->route('admin.checklist.index')->with('ok', 'Pregunta agregada.');
    }

    public function edit(ChecklistItem $item)
    {
        return view('admin.checklist.form', [
            'item' => $item->load('section'),
            'secciones' => collect(),
        ]);
    }

    public function update(Request $request, ChecklistItem $item)
    {
        $item->update($request->validate([
            'nombre' => 'required|string|max:100',
            'criterio' => 'nullable|string|max:300',
        ]));

        return redirect()->route('admin.checklist.index')->with('ok', 'Pregunta actualizada.');
    }

    public function toggle(ChecklistItem $item)
    {
        $item->update(['activo' => ! $item->activo]);

        return back()->with('ok', $item->activo ? 'Pregunta activada.' : 'Pregunta desactivada.');
    }
}
