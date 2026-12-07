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
            'name'     => 'mppt',
            'email'    => 'mppt@transporte.gob.ve',
            'password' => bcrypt('Admin123'),
        ]);

        $this->command->info('Usuario mppt creado correctamente.');
    }
}
