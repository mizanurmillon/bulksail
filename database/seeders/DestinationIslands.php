<?php

namespace Database\Seeders;

use App\Models\DestinationIslands as ModelsDestinationIslands;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DestinationIslands extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seeding destination islands data
        // Your code here
        ModelsDestinationIslands::create([
            'island' => 'ST Thomas',
            'island_code' => 'BVI',
            'delivery_rate' => 2
        ],[
            'island' => 'Tortola',
            'island_code' => 'BVI',
            'delivery_rate' => 2
        ],[
            'island' => 'St Croix',
            'island_code' => 'USVI',
            'delivery_rate' => 6
        ],[
            'island' => 'St Maarten',
            'island_code' => 'USA',
            'delivery_rate' => 6
         ]);
    }
}
