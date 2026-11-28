<?php

namespace Database\Seeders;

use App\Models\Court;
use Illuminate\Database\Seeder;

class CourtSeeder extends Seeder
{
    public function run(): void
    {
        Court::firstOrCreate(
            ['name' => 'Pickleball 01'],
            [
                'sport' => 'pickleball',
                'hourly_rate' => 120000
            ]
        );

        Court::firstOrCreate(
            ['name' => 'Pickleball 02'],
            [
                'sport' => 'pickleball',
                'hourly_rate' => 120000
            ]
        );

        Court::firstOrCreate(
            ['name' => 'Tennis 01'],
            [
                'sport' => 'tennis',
                'hourly_rate' => 200000
            ]
        );
    }
}
