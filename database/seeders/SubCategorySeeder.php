<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // Create subcategories
        DB::table('sub_categories')->insert([
            [
                'category_id' => 1,
                'name' => 'Dogs and cats',
                'rate_of_duty' => 5,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 1,
                'name' => 'Cage birds',
                'rate_of_duty' => 1,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 1,
                'name' => 'All other animals',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 2,
                'name' => 'Dead poultry, fresh chilled or frozen',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 2,
                'name' => 'All other goods',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 3,
                'name' => 'Fish, salted, in brine or dried',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 3,
                'name' => 'All other goods',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 4,
                'name' => 'Butter',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 4,
                'name' => 'All other goods',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 5,
                'name' => 'Blood powder, blood plasma, liquid human blood',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 5,
                'name' => 'Bone meal and bone powder',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 6,
                'name' => 'Fruit stocks and fruit trees, shrubs, and plants',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 6,
                'name' => 'All other goods',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 7,
                'name' => 'Fresh or chilled vegetables',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 7,
                'name' => 'All other goods',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 8,
                'name' => 'Dried fruit',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 8,
                'name' => 'Fruit preserved by freezing',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 8,
                'name' => 'Nuts other than coconuts or peanuts',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [


                'category_id' => 8,
                'name' => 'All other goods',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 9,
                'name' => 'All items',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 10,
                'name' => 'Sweet corn on the cob',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 10,
                'name' => 'Rice, whole further processed',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 10,
                'name' => 'Prepared bird seed',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 10,
                'name' => 'All other goods',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 11,
                'name' => 'Wheat flour',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 11,
                'name' => ' Corn meal',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 11,
                'name' => ' Starch',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 11,
                'name' => 'All other goods',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 12,
                'name' => 'Cereal straw, fodder roots',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 12,
                'name' => 'Flower, fruit, and vegetable seeds',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 12,
                'name' => 'All other goods',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 13,
                'name' => 'All items',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 14,
                'name' => 'All items',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 15,
                'name' => 'Cooking oils',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 15,
                'name' => 'Peanut (groundnut) butter',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 15,
                'name' => 'All other goods',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 16,
                'name' => 'Caviar and caviar substitutes',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 16,
                'name' => 'Preserved crustaceans',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 16,
                'name' => 'All other goods',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 17,
                'name' => 'Sugar confectionery',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 17,
                'name' => 'All other goods',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 18,
                'name' => 'Cocoa powder',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 18,
                'name' => 'Chocolate and chocolate confectionery',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 18,
                'name' => 'All other goods',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 19,
                'name' => 'Preparations of flour, starch or malt',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 19,
                'name' => 'Communion wafers',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 19,
                'name' => 'All other goods',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 20,
                'name' => 'Olives',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 20,
                'name' => 'Potato crisps',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 20,
                'name' => 'Fruit preserved by sugar (drained, glazed)',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 20,
                'name' => 'Nuts (roasted or salted)',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 20,
                'name' => 'All other goods',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 21,
                'name' => 'Ice Cream (containing fat)',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 21,
                'name' => 'Prepared pet foods',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 21,
                'name' => 'All other goods',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 22,
                'name' => 'Water and ice',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],

            [
                'category_id' => 22,
                'name' => 'Aerated waters',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],

            [
                'category_id' => 22,
                'name' => 'Beer made from malt',
                'rate_of_duty' => 1.10,
                'type' => 'fixed',
                'status' => 'active'
            ],

            [
                'category_id' => 22,
                'name' => 'Wine (all kinds)',
                'rate_of_duty' => 1.20,
                'type' => 'fixed',
                'status' => 'active'
            ],

            [
                'category_id' => 22,
                'name' => 'Other fermented beverages',
                'rate_of_duty' => 0.90,
                'type' => 'fixed',
                'status' => 'active'
            ],

            [
                'category_id' => 22,
                'name' => 'Spirits (varies by type)',
                'rate_of_duty' => 3.00,
                'type' => 'fixed',
                'status' => 'active'
            ],

            [
                'category_id' => 23,
                'name' => 'Prepared animal fodder',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],

            [
                'category_id' => 24,
                'name' => 'Unmanufactured tobacco (per lb)',
                'rate_of_duty' => 50,
                'type' => 'fixed',
                'status' => 'active'
            ],

            [
                'category_id' => 24,
                'name' => 'Manufactured tobacco (per lb)',
                'rate_of_duty' => 55,
                'type' => 'fixed',
                'status' => 'active'
            ],

            [
                'category_id' => 25,
                'name' => 'Salt (per 100 lbs)',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],

            [
                'category_id' => 25,
                'name' => 'Portland cement',
                'rate_of_duty' => 18,
                'type' => 'fixed',
                'status' => 'active'
            ],

            [
                'category_id' => 25,
                'name' => 'All other goods',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],

            [
                'category_id' => 26,
                'name' => 'All items',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],

            [
                'category_id' => 27,
                'name' => 'Peat',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],

            [
                'category_id' => 27,
                'name' => 'Hydrocarbon oils',
                'rate_of_duty' => 32,
                'type' => 'fixed',
                'status' => 'active'
            ],

            [
                'category_id' => 27,
                'name' => 'Petroleum gases',
                'rate_of_duty' => 1.20,
                'type' => 'fixed',
                'status' => 'active'
            ],

            [
                'category_id' => 27,
                'name' => 'All other goods',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],

            [
                'category_id' => 28,
                'name' => 'Caustic soda',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],

            [
                'category_id' => 28,
                'name' => 'Nitrates, phosphates, sulphates (fertiliser grades)',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],

            [
                'category_id' => 29,
                'name' => 'All items',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],

            [
                'category_id' => 30,
                'name' => 'Anti-sera, vaccines',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],

            [
                'category_id' => 30,
                'name' => 'Antibiotics',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],

            [
                'category_id' => 30,
                'name' => 'Insulin preparation',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],

            [
                'category_id' => 30,
                'name' => 'All other goods',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],

            [
                'category_id' => 31,
                'name' => 'All items',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],

            [
                'category_id' => 32,
                'name' => 'Anti-fouling marine paints',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],

            [
                'category_id' => 32,
                'name' => 'All other goods',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],

            [
                'category_id' => 33,
                'name' => 'Tooth-paste, tooth-powder',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],

            [
                'category_id' => 33,
                'name' => 'All other goods',
                'rate_of_duty' => 20,
                'type' => 'percentage',
                'status' => 'active'
            ],

            [
                'category_id' => 34,
                'name' => 'Hard soap in blocks, bars or tablets',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],

            [
                'category_id' => 34,
                'name' => 'All other goods',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],

            [
                'category_id' => 35,
                'name' => 'Glues',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],

            [
                'category_id' => 36,
                'name' => 'Matches',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],

            [
                'category_id' => 36,
                'name' => 'All other goods',
                'rate_of_duty' => 25,
                'type' => 'percentage',
                'status' => 'active'
            ],

            [
                'category_id' => 37,
                'name' => 'All other goods',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 38,
                'name' => 'Insecticides, fungicides',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 38,
                'name' => 'All other goods',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 39,
                'name' => 'Strip not exceeding 4” width',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 39,
                'name' => 'Floor covering in sheet or tile form',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 39,
                'name' => 'All other goods',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 40,
                'name' => 'Floor coverings in sheet or tile form',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 40,
                'name' => 'All other goods',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 41,
                'name' => 'All items',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 42,
                'name' => 'All items',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 43,
                'name' => 'All items',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 44,
                'name' => 'Lumber in the rough',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 44,
                'name' => 'Shingles',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 44,
                'name' => 'Parquet flooring',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 44,
                'name' => 'Lamps and light fittings',
                'rate_of_duty' => 20,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 44,
                'name' => 'All other goods',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 45,
                'name' => 'Sheet and tiles',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 45,
                'name' => 'All other goods',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 46,
                'name' => 'All items',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 47,
                'name' => 'All items',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 48,
                'name' => 'Trade advertising material',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 48,
                'name' => 'All other goods',
                'rate_of_duty' => 15,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 49,
                'name' => 'Picture postcards',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 49,
                'name' => 'All other goods',
                'rate_of_duty' => 15,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 50,
                'name' => 'All items',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 51,
                'name' => 'Canvas and sailcloth',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 51,
                'name' => 'All other goods',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 52,
                'name' => 'All items',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 53,
                'name' => 'All items',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 54,
                'name' => 'Canvas and sailcloth',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 54,
                'name' => 'All other goods',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 55,
                'name' => 'Canvas and sailcloth',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 55,
                'name' => 'All other goods',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 56,
                'name' => 'All items',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 57,
                'name' => 'All items',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 58,
                'name' => 'All items',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 59,
                'name' => 'Roofing felt',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 59,
                'name' => 'Twine, cordage, ropes, and cables',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 59,
                'name' => 'All other goods',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 60,
                'name' => 'All items',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 61,
                'name' => 'Games wear identifiable as such',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 61,
                'name' => 'All other goods',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 62,
                'name' => 'Sails',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 62,
                'name' => 'Electric lamp shades',
                'rate_of_duty' => 20,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 62,
                'name' => 'All other goods',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 63,
                'name' => 'Rags',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 64,
                'name' => 'Cricket pads, shinguards',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 64,
                'name' => 'Sports footwear identifiable as such',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 64,
                'name' => 'All other goods',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 65,
                'name' => 'Sports headgear identifiable as such',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 65,
                'name' => 'All other goods',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 66,
                'name' => 'All items',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 67,
                'name' => 'All items',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 68,
                'name' => 'Tiles manufactured',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 68,
                'name' => 'All other goods',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 69,
                'name' => 'Tiles',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 69,
                'name' => 'Bottles not exceeding 20 cents',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 70,
                'name' => 'Tiles',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 70,
                'name' => 'Bottles not exceeding 20 cents',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 70,
                'name' => 'able lamps and light fittings',
                'rate_of_duty' => 20,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 70,
                'name' => 'All other goods',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 71,
                'name' => 'Gold and Silver bullion',

                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 71,
                'name' => 'All other goods',
                'rate_of_duty' => 20,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 72,
                'name' => 'All items',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 73,
                'name' => 'Tubes, pipes, and tube fittings',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 73,
                'name' => 'All other goods',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 74,
                'name' => 'Ships parts and articles',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 74,
                'name' => 'All other goods',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 75,
                'name' => 'All items',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 76,
                'name' => 'Wire, netting, and posts',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 76,
                'name' => 'All other goods',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 77,
                'name' => 'All items',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 78,
                'name' => 'Tube, pipe, and fittings',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 78,
                'name' => 'All other goods',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 79,
                'name' => 'Tube, pipe, and fittings',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 79,
                'name' => 'All other goods',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 80,
                'name' => 'All items',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 81,
                'name' => 'All items',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 82,
                'name' => 'Hand tools for agriculture',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 82,
                'name' => 'All other goods',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 83,
                'name' => 'Fittings for furniture, doors, etc.',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 83,
                'name' => 'All other goods',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 84,
                'name' => 'Internal combustion engines',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 84,
                'name' => 'All other goods',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 85,
                'name' => 'Motor vehicle parts',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 85,
                'name' => 'All other goods',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 86,
                'name' => 'Containers',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 86,
                'name' => 'All other goods',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 87,
                'name' => 'Tractors, lorries',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 87,
                'name' => 'Motor cycles, scooters',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 87,
                'name' => 'Invalid carriages',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 87,
                'name' => 'Baby carriages',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 87,
                'name' => 'All other goods',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 88,
                'name' => 'All items',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 89,
                'name' => 'Light vessels',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 89,
                'name' => 'All other goods',
                'rate_of_duty' => 1,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 90,
                'name' => 'Cameras, lenses',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 90,
                'name' => 'Surgical instruments',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 90,
                'name' => 'All other goods',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 91,
                'name' => 'Watches',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 91,
                'name' => 'All other goods',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 92,
                'name' => 'Electrically operated musical instruments',
                'rate_of_duty' => 20,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 92,
                'name' => 'All other goods',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 93,
                'name' => 'All items',
                'rate_of_duty' => 20,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 94,
                'name' => 'All items',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 95,
                'name' => 'All items',
                'rate_of_duty' => 20,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 96,
                'name' => 'All items',
                'rate_of_duty' => 10,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 97,
                'name' => ' Appliances and requisites for gymnastics',
                'rate_of_duty' => 5,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 97,
                'name' => 'All other goods',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 98,
                'name' => 'All items',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],
            [
                'category_id' => 99,
                'name' => 'Postage stamps',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 99,
                'name' => ' Collections of collectors pieces',
                'rate_of_duty' => 0,
                'type' => 'fixed',
                'status' => 'active'
            ],
            [
                'category_id' => 99,
                'name' => 'All other goods',
                'rate_of_duty' => 15,
                'type' => 'percentage',
                'status' => 'active'
            ],

        ]);

        // foreach ($subcategories as $subcategory) {
        //     \App\Models\SubCategory::create($subcategory);
        // }
    }
}
