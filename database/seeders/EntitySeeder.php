<?php

namespace Database\Seeders;

use App\Models\Entity;
use Illuminate\Database\Seeder;

class EntitySeeder extends Seeder
{
    public function run(): void
    {
        $entities = [
            'Ministerio del Poder Popular para Transporte',
            'Instituto Nacional de Aeronáutica Civil (INAC)',
            'Instituto Nacional de los Espacios Acuáticos (INEA)',
            'Instituto de Ferrocarriles del Estado (IFE)',
            'Metro de Caracas',
        ];

        foreach ($entities as $entity) {
            Entity::create(['name' => $entity]);
        }
    }
}