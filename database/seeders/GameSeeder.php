<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        Game::create([
            'room_id' => 1, // La Puerta Verde
            'played_at' => now()->subDays(1),
            'completed' => true,
            'theme' => 'Misterio',
            'difficulty' => 'Media',
            'duration_minutes' => 60,
            'min_players' => 2,
            'max_players' => 6,
            'time_left_minutes' => 5,
            'hints_used' => 2,
            'rating' => 4,
            'notes' => 'Gran experiencia.',
        ]);
    }
}