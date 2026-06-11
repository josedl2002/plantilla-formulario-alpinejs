<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'admin',
            'email'    => 'admin@transporte.gob.ve',
            'password' => bcrypt('123456'),
        ]);

        $this->command->info('Usuario admin creado correctamente.');
    }
}
