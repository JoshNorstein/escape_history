<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        Room::create([
            'company_id' => 1, // Assuming Vicio Mental
            'city_id' => 1, // Madrid
            'name' => 'La Puerta Verde',
            'description' => 'Una sala de escape room misteriosa.',
            'notes' => 'Notas adicionales.',
            'min_players' => 2,
            'max_players' => 6,
            'duration_minutes' => 60,
            'min_price' => 50.00,
            'max_price' => 110.00,
            'audience_age' => '16+',
            'is_combat_mode' => false,
            'rank' => 1,
            'image_url' => 'https://example.com/room.jpg',
        ]);
    }
}