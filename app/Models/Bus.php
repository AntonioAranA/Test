<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Bus extends Model
{
    protected $guarded = [];
    protected $casts = ['activo' => 'boolean'];

    protected static function booted(): void
    {
        static::creating(function (Bus $bus) {
            $bus->token ??= Str::random(16);
        });
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class);
    }
}
