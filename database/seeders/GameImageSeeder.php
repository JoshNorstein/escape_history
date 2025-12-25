<?php

namespace Database\Seeders;

use App\Models\GameImage;
use Illuminate\Database\Seeder;

class GameImageSeeder extends Seeder
{
    public function run(): void
    {
        GameImage::create([
            'game_id' => 1,
            'src' => 'https://example.com/game1.jpg',
            'thumb' => 'https://example.com/game1_thumb.jpg',
            'description' => 'Foto del grupo en la sala.',
        ]);
    }
}