<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChecklistSection extends Model
{
    protected $guarded = [];

    public function items()
    {
        return $this->hasMany(ChecklistItem::class)->orderBy('orden');
    }

    public static function paraFormulario(): array
    {
        return static::with(['items' => fn ($q) => $q->where('activo', true)])
            ->orderBy('numero')
            ->get()
            ->mapWithKeys(fn ($s) => [$s->numero => [
                'titulo' => $s->titulo,
                'items' => $s->items->mapWithKeys(fn ($i) => [$i->codigo => [$i->nombre, $i->criterio]])->all(),
            ]])
            ->all();
    }
}
