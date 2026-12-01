<?php

namespace Database\Seeders;

use App\Models\Bus;
use App\Models\Pago;
use App\Models\Tarifa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoPagosSeeder extends Seeder
{
    public function run(): void
    {
        // $buses = collect(['ABCD12', 'WXYZ34', 'PQRS56'])
        //     ->map(fn ($patente) => Bus::create(['patente' => $patente]));

        // $tarifas = collect([
        //     ['Santiago', 'Valparaíso', 6500],
        //     ['Santiago', 'Los Andes', 5500],
        //     ['Santiago', 'La Serena', 14000],
        //     ['Valparaíso', 'Viña del Mar', 1200],
        // ])->map(fn ($t) => Tarifa::create([
        //     'origen' => $t[0],
        //     'destino' => $t[1],
        //     'precio' => $t[2],
        // ]));

        // for ($i = 0; $i < 25; $i++) {
        //     $tarifa = $tarifas->random();
        //     $cantidad = rand(1, 3);
        //     $estado = collect(['pagado', 'pagado', 'pagado', 'pagado', 'rechazado', 'pendiente'])->random();
        //     $fecha = now()->subDays(rand(0, 9))->setTime(rand(6, 22), rand(0, 59));

        //     Pago::create([
        //         'bus_id' => $buses->random()->id,
        //         'tarifa_id' => $tarifa->id,
        //         'cantidad' => $cantidad,
        //         'monto' => $tarifa->precio * $cantidad,
        //         'estado' => $estado,
        //         'codigo' => Str::upper(Str::random(8)),
        //         'pagado_at' => $estado === 'pagado' ? $fecha : null,
        //         'created_at' => $fecha,
        //         'updated_at' => $fecha,
        //     ]);
        // }
    }
}
