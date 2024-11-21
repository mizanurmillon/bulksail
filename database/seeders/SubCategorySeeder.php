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
            ['category_id' => 1, 'name' => 'Dogs and cats', 'rate_of_duty' => 5.00],
            ['category_id' => 1, 'name' => 'Cage birds', 'rate_of_duty' => 1.00],
            ['category_id' => 1, 'name' => 'All other animals', 'rate_of_duty' => 0.00],
            ['category_id' => 2, 'name' => 'Dead poultry, fresh chilled or frozen', 'rate_of_duty' => 0.00],
            ['category_id' => 2, 'name' => 'All other goods', 'rate_of_duty' => 0.00],
            ['category_id' => 3, 'name' => 'Fish, salted, in brine or dried', 'rate_of_duty' => 0.00],
            ['category_id' => 3, 'name' => 'All other goods', 'rate_of_duty' => 15],
            ['category_id' => 4, 'name' => 'Butter', 'rate_of_duty' => 15],
            ['category_id' => 4, 'name' => 'All other goods', 'rate_of_duty' => 5],
            ['category_id' => 5, 'name' => 'Blood powder, blood plasma, liquid human blood', 'rate_of_duty' => 0.00],
            ['category_id' => 5, 'name' => 'Bone meal and bone powder', 'rate_of_duty' => 0.00],
            ['category_id' => 6, 'name' => '(a) Fruit stocks and fruit trees, shrubs, and plants', 'rate_of_duty' => 0.00],
            ['category_id' => 6, 'name' => 'All other goods', 'rate_of_duty' => 5],
            ['category_id' => 7, 'name' => 'Fresh or chilled vegetables', 'rate_of_duty' => 0.00],
            ['category_id' => 7, 'name' => 'All other goods', 'rate_of_duty' => 5],
            ['category_id' => 8, 'name' => 'Dried fruit', 'rate_of_duty' => 10],
            ['category_id' => 8, 'name' => 'Fruit preserved by freezing', 'rate_of_duty' => 10],
            ['category_id' => 8, 'name' => ' Nuts other than coconuts or peanuts', 'rate_of_duty' => 0.00],
            ['category_id' => 8, 'name' => 'All other goods', 'rate_of_duty' => 5],
            ['category_id' => 9, 'name' => 'All items', 'rate_of_duty' => 10],
            ['category_id' => 10, 'name' => 'Sweet corn on the cob', 'rate_of_duty' => 5],
            ['category_id' => 10, 'name' => 'Rice, whole further processed', 'rate_of_duty' => 0.00],
            ['category_id' => 10, 'name' => 'Prepared bird seed', 'rate_of_duty' => 15],
            ['category_id' => 10, 'name' => 'All other goods', 'rate_of_duty' => 0.00],
            ['category_id' => 11, 'name' => 'Wheat flour', 'rate_of_duty' => 0.00],
            ['category_id' => 11, 'name' => 'Corn meal', 'rate_of_duty' => 0.00],
            ['category_id' => 11, 'name' => 'Starch', 'rate_of_duty' => 15],
            ['category_id' => 11, 'name' => 'All other goods', 'rate_of_duty' =>15],
            ['category_id' => 12, 'name' => 'Cereal straw, fodder roots', 'rate_of_duty' => 0.00],
            ['category_id' => 12, 'name' => 'Flower, fruit, and vegetable seeds', 'rate_of_duty' => 0.00],
            ['category_id' => 12, 'name' => 'All other goods', 'rate_of_duty' => 5],
            ['category_id' => 13, 'name' => 'All items', 'rate_of_duty' => 10],
            ['category_id' => 14, 'name' => 'All items', 'rate_of_duty' => 0.00],
            ['category_id' => 15, 'name' => 'Cooking oils', 'rate_of_duty' => 10],
            ['category_id' => 15, 'name' => 'Peanut (groundnut) butter', 'rate_of_duty' => 10],
            ['category_id' => 15, 'name' => 'All other goods', 'rate_of_duty' => 5],
        ];

        foreach ($subcategories as $subcategory) {
            \App\Models\SubCategory::create($subcategory);
        }
    }
}
