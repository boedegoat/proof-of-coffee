<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Root Access',
                'description' => 'Bold and energizing classic Americano coffee.',
                'price_cents' => 10000,
                'image_url' => 'rootaccess.jpg',
                'type' => 'coffee',
            ],
            [
                'name' => 'Arencrypt',
                'description' => 'Creamy palm sugar coffee with Oatside milk, naturally sweet.',
                'price_cents' => 15000,
                'image_url' => 'arencrypt.jpg',
                'type' => 'coffee',
            ],
            [
                'name' => 'Buffer Overflow',
                'description' => 'Ice cream coffee with a refreshing and sweet cold sensation.',
                'price_cents' => 20000,
                'image_url' => 'bufferoverflow.jpg',
                'type' => 'coffee',
            ],
            [
                'name' => 'Chocolate Debug',
                'description' => 'Donuts with a rich, sweet chocolate flavor and topped with icing.',
                'price_cents' => 7000,
                'image_url' => 'chocolatedebug.jpg',
                'type' => 'donut',
            ],
            [
                'name' => 'Blocknut',
                'description' => 'A donut topped with crunchy chocolate and peanuts.',
                'price_cents' => 7000,
                'image_url' => 'blocknut.jpg',
                'type' => 'donut',
            ],
            [
                'name' => 'Powder Proof',
                'description' => 'Donuts sprinkled with powdered sugar.',
                'price_cents' => 7000,
                'image_url' => 'powderproof.jpg',
                'type' => 'donut',
            ],
            [
                'name' => 'Cheese Chain',
                'description' => 'Donuts with grated cheese and milk cream.',
                'price_cents' => 7000,
                'image_url' => 'cheesechain.jpg',
                'type' => 'donut',
            ],
        ];

        foreach ($products as $data) {
            Product::updateOrCreate(
                ['name' => $data['name']],
                $data
            );
        }
    }
}
