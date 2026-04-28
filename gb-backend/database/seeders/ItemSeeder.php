<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $supplies = Category::where('name', 'Supplies')->first();
        $consumables = Category::where('name', 'Consumables')->first();
        $personalItems = Category::where('name', 'Personnel-Provided Items')->first();

        // Define items for each category
        $itemsByCategory = [
            $supplies->id => [
                'Sterile Surgical Gloves',
                'Triangular Bandage',
                'Adhesive Bandages (Band-Aid)',
                'Glow Sticks',
                'Pouches',
                'Safety Gloves',
                'Poncho/Raincoat',
                'Hot Water Bag',
                'Flashlight',
                'Emergency First Aid Guide',
            ],
            $consumables->id => [
                'Antihistamines',
                'Oral Rehydration Salts',
                'Eye Drops or Saline Eye Wash',
                'Burn Ointment',
                'Povidone Iodine',
                'Hydrogen Peroxide',
                'Cotton Balls',
            ],
            $personalItems->id => [
                'Bottled Water',
                'Non-perishable Snacks (e.g., Ready to Eat Food/Energy Bars)',
                'Personal hygiene Items',
                'Copies of Important Documents (e.g., IDs, Emergency Contacts)',
                'Face masks',
                'Sanitizers',
                'Phone Charger/Power bank for mobile devices',
            ],
        ];
        
        foreach ($itemsByCategory as $categoryId => $itemNames) {
            foreach ($itemNames as $itemName) {
                Item::factory()->create([
                    'name' => $itemName,
                    'prescribe_quantity' => fake()->numberBetween(1, 10),
                    'category_id' => $categoryId,
                ]);
            }
        }
    }
}
