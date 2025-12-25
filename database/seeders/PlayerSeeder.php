<?php

namespace Database\Seeders;

use App\Models\Player;
use Illuminate\Database\Seeder;

class PlayerSeeder extends Seeder
{
    public function run(): void
    {
        Player::create([
            'name' => 'Juan Pérez',
            'email' => 'juan@example.com',
        ]);

        Player::create([
            'name' => 'María García',
            'email' => 'maria@example.com',
        ]);
    }
}