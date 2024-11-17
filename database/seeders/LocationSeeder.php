<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Locations;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $locations = [
            [
                'location_name' => 'St. Thomas',
                'order_deadline' => ' Orders placed by Thursday 9 AM',
                'pickup_day' => 'Available for pickup the following Tuesday',
                'location_address' => 'Sea World, 3816 Crown Bay, 00802',
                'location_phone' => '(+123) 456-7890',
            ],[
                'location_name' => 'Tortola',
                'order_deadline' => ' Orders placed by Thursday 9 AM',
                'pickup_day' => 'Available for pickup the following Friday',
                'location_address' => 'Resort Bay Foods, Cedar Building #1, Port Purcell, Tortola, VI',
                'location_phone' => '(+123) 456-7892',
            ],[
                'location_name' => 'St. Maarten',
                'order_deadline' => ' Orders placed by Thursday 9 AM',
                'pickup_day' => 'Available for pickup the following Friday',
                'location_address' => 'Amsterdam Cheese and Liquor Store, 1 Emma Plein, Philipsburg, Sint Maarten',
                'location_phone' => '(+123) 456-7893',
            ],[
                'location_name' => 'St. Croix',
                'order_deadline' => ' Orders placed by Thursday 9 AM',
                'pickup_day' => 'Available for pickup the following Monday',
                'location_address' => 'Amsterdam Cheese and Liquor Store, 1 Emma Plein, Philipsburg, Sint Maarten',
                'location_phone' => '(+123) 456-7894',
            ]
        ];
        foreach($locations as $location){
            Locations::create($location);
        }
    }
}
