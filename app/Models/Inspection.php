<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inspection extends Model
{
    protected $guarded = [];
    protected $casts = [
        'fecha_hora' => 'datetime',
        'licencia_a3_vigente_hasta' => 'date',
    ];

    public function items() { return $this->hasMany(InspectionItem::class); }
}
