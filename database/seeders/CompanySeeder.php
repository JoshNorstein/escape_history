<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        Company::create([
            'name' => 'Vicio Mental',
            'logo' => 'https://example.com/logo.png',
            'website' => 'https://viciomentalescaperoom.com',
            'description' => 'Empresa de escape rooms en Madrid.',
        ]);
    }
}