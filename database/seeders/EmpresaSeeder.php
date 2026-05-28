<?php

namespace Database\Seeders;

use App\Models\Empresa;
use Illuminate\Database\Seeder;

class EmpresaSeeder extends Seeder
{
    public function run(): void
    {
        $empresas = [
            'Spidi',
            'Wawa',
            'Bolo',
            'En la Parada',
            'Movi',
            'Movil Pass',
            'Crypto Caribean',
            'Yango',
        ];

        foreach ($empresas as $empresa) {
            Empresa::create(['name' => $empresa]);
        }
    }
}
