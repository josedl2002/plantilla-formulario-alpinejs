<?php

namespace Database\Seeders;

use App\Models\Entity;
use Illuminate\Database\Seeder;

class EntitySeeder extends Seeder
{
    public function run(): void
    {
        $entities = [
            'AEROPOSTAL',
            'BAER',
            'BOLIPUERTOS',
            'C.A. METRO',
            'CONFERRY',
            'CONVIASA',
            'CORPO METROBUS VZLA',
            'CORPOLOGÍSTICA',
            'DIANCA',
            'DVMPDIT',
            'EANSA',
            'ENVIAL',
            'FERROLASA',
            'FONTUR',
            'FUVIDIT',
            'IAIM',
            'IFE',
            'INAC',
            'INC',
            'INEA',
            'IPOSTEL',
            'METRO DE CARACAS',
            'METRO DE MARACAIBO',
            'METRO DE VALENCIA',
            'METRO LOS TEQUES',
            'METRO MARACAIBO',
            'METROBUS VZLA',
            'MLTE',
            'PLANIFICACIÓN',
            'PLANTA YUTONG',
            'SAVA',
            'SITSSA',
            'TRANS TÁCHIRA',
            'TRANSANZOÁTEGUI',
            'TRANSTOCUYO',
            'TROMERCA',
            'UNETRANS',
            'VENAVEGA',
            'VICEMINISTERIO ACUÁTICO',
            'VICEMINISTERIO TERRESTRE',
            'VMPDIT',
            'VMTT',
            'YUTONG',
        ];

        foreach ($entities as $entity) {
            Entity::create(['name' => $entity]);
        }
    }
}