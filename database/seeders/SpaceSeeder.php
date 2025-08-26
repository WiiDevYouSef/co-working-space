<?php

namespace Database\Seeders;

use App\Models\Space;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SpaceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Space::insert([
            [
                'name' => 'Open Desk A1',
                'type' => 'desk',
                'capacity' => 1,
                'price_per_hour' => 20,
                'has_internet' => true,
                'has_ac' => true,
                'has_cafe' => true,
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Meeting Room Alpha',
                'type' => 'room',
                'capacity' => 6,
                'price_per_hour' => 120,
                'has_internet' => true,
                'has_ac' => true,
                'has_cafe' => false,
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Quiet Desk B2',
                'type' => 'desk',
                'capacity' => 1,
                'price_per_hour' => 15,
                'has_internet' => true,
                'has_ac' => false,
                'has_cafe' => true,
                'status' => 'available',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
