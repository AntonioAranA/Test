<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    protected $guarded = [];
    protected $casts = ['pagado_at' => 'datetime'];

    public function bus()
    {
        return $this->belongsTo(Bus::class);
    }

    public function tarifa()
    {
        return $this->belongsTo(Tarifa::class);
    }
}
