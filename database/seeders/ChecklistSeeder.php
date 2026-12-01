<?php

namespace Database\Seeders;

use App\Models\ChecklistSection;
use Illuminate\Database\Seeder;

class ChecklistSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('checklist.secciones') as $numero => $s) {
            $section = ChecklistSection::create(['numero' => $numero, 'titulo' => $s['titulo']]);

            $orden = 1;
            foreach ($s['items'] as $codigo => [$nombre, $criterio]) {
                $section->items()->create([
                    'codigo' => $codigo,
                    'nombre' => $nombre,
                    'criterio' => $criterio,
                    'orden' => $orden++,
                ]);
            }
        }
    }
}
