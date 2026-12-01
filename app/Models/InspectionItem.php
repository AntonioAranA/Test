<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InspectionItem extends Model
{
    public $timestamps = false;
    protected $guarded = [];

    public function inspection() { return $this->belongsTo(Inspection::class); }
}
