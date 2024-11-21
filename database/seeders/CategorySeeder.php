<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Live Animals'],
            ['name' => 'Meat and Edible Meat Offals'],
            ['name' => 'Fish'],
            ['name' => 'Crustaceans and Molluscs'],
            ['name' => 'Dairy Produce: Birds Eggs; Natural Honey'],
            ['name' => 'Products of Animal Origin Not Elsewhere Specified'],
            ['name' => 'Live Trees and Other Plants Bulbs'],
            ['name' => 'Edible Vegetables and Certain Roots and Tubers'],
            ['name' => 'Edible Fruit and Nuts'],
            ['name' => 'Peel of Melons and Citrus Fruit'],
            ['name' => 'Coffee, Tea, Mate and Spices'],
            ['name' => 'Cereals'],
            ['name' => 'Products of the Milling Industry'],
            ['name' => 'Oil Seeds and Oleaginous Fruit'],
            ['name' => 'Raw Materials Suitable for Dyeing'],
            ['name' => 'Vegetable Materials for Plaiting'],
            ['name' => 'Animal and Vegetable Fats and Oils'],
            ['name' => 'Preparations of Meat, Fish, and Crustaceans'],
            ['name' => 'Sugar and Sugar Confectionery'],
            ['name' => 'Cocoa and Cocoa Preparations'],
            ['name' => 'Preparations of Cereals, Flour or Starch'],
            ['name' => 'Preparations of Vegetable Oils'],
            ['name' => 'Beverages, Spirits, and Vinegar'],
            ['name' => 'Residues and Waste from Food Industries'],
            ['name' => 'Tobacco and Snuff'],
            ['name' => 'Salt, Sulphur, Earths, and Stone'],
            ['name' => 'Metallic Ores, Slag, and Ash'],
            ['name' => 'Mineral Fuels, Mineral Oils, and Products'],
            ['name' => 'Inorganic Chemicals'],
            ['name' => 'Organic Chemicals'],
            ['name' => 'Pharmaceuticals and Medicinal Products'],
            ['name' => 'Fertilizers'],
            ['name' => 'Tanning and Dyeing Extracts'],
            ['name' => 'Essential Oils and Resinoids'],
            ['name' => 'Soap and Surface Active Agents'],
            ['name' => 'Albuminoidal Substances'],
            ['name' => 'Explosives and Pyrotechnic Products'],
            ['name' => 'Photographic and Cinematographic Goods'],
            ['name' => 'Miscellaneous Chemical Products'],
            ['name' => 'Artificial Resins and Plastic Materials'],
            ['name' => 'Rubber and Articles Thereof'],
            ['name' => 'Articles of Leather'],
            ['name' => 'Furskins and Artificial Fur'],
            ['name' => 'Wood and Articles of Wood'],
            ['name' => 'Cork and Articles of Cork'],
            ['name' => 'Manufactures of Straw and Other Plaiting Materials'],
            ['name' => 'Paper Making Material'],
            ['name' => 'Paper and Paper Board'],
            ['name' => 'Printed Books and Newspapers'],
            ['name' => 'Silk and Waste Silk'],
            ['name' => 'Man-Made Fibres'],
            ['name' => 'Metallised Textiles'],
            ['name' => 'Wool and Other Animal Hair'],
            ['name' => 'Flax and Ramie'],
            ['name' => 'Cotton'],
            ['name' => 'Man-Made Fibres (Discontinuous)'],
            ['name' => 'Other Vegetable Textile Materials'],
            ['name' => 'Carpets, Mats, and Tapestries'],
            ['name' => 'Wadding and Felt'],

        ];
        foreach ($categories as $category) {
            \App\Models\Category::create($category);
        }
    }
}
