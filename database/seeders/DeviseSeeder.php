<?php

namespace Database\Seeders;

use App\Models\Devise;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DeviseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Devise::factory()->create([
            'name' => 'Ariary',
            'code' => 'MGA',
            'symbol' => 'Ar',
            'is_default' => true,
        ]);

        Devise::factory()->create([
            'name' => 'Euro',
            'code' => 'EUR',
            'symbol' => '€',
            'is_default' => false,
        ]);

        Devise::factory()->create([
            'name' => 'US Dollar',
            'code' => 'USD',
            'symbol' => '$',
            'is_default' => false,
        ]);
    }
}
