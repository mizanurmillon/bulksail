<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // Create subcategories
        $subcategories = [
            ['name' => 'Electronics', 'category_id' => 1, 'rate_of_duty' => 5 , 'status' =>'active'],
            ['name' => 'Clothing', 'category_id' => 1, 'rate_of_duty' => 5, 'status' =>'active'],
            ['name' => 'Home & Garden', 'category_id' => 1 , 'rate_of_duty' => 5, 'status' =>'active'],
            ['name' => 'Books', 'category_id' => 2, 'rate_of_duty' => 3, 'status' =>'active'],
            ['name' => 'Stationery', 'category_id' => 2 , 'rate_of_duty' => 3, 'status' =>'active'],
            ['name' => 'Gifts', 'category_id' => 2, 'rate_of_duty' => 3, 'status' =>'active'],
            ['name' => 'Toys', 'category_id' => 3 , 'rate_of_duty' => 3, 'status' =>'active'],
            ['name' => 'Sports', 'category_id' => 3 , 'rate_of_duty' => 10, 'status' =>'active'],
            ['name' => 'Outdoor', 'category_id' => 3, 'rate_of_duty' => 10, 'status' =>'active'],
            ['name' => 'Health & Beauty', 'category_id' => 4 , 'rate_of_duty' => 5, 'status' =>'active'],
            ['name' => 'Fashion', 'category_id' => 4, 'rate_of_duty' => 15, 'status' =>'active'],
            ['name' => 'Sports & Outdoors', 'category_id' => 4, 'rate_of_duty' => 15, 'status' =>'active'],
        ];

        foreach ($subcategories as $subcategory) {
            \App\Models\SubCategory::create($subcategory);
        }
    }
}
