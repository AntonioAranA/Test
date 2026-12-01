<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChecklistItem extends Model
{
    protected $guarded = [];
    protected $casts = ['activo' => 'boolean'];

    public function section()
    {
        return $this->belongsTo(ChecklistSection::class, 'checklist_section_id');
    }
}
