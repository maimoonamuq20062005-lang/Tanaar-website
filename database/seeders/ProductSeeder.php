<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\User;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       
        $seller = User::firstOrCreate(
            ['email' => 'seller@example.com'],
            [
                'first_name' => 'Handmade',
                'last_name' => 'Shop',
                'password' => bcrypt('password123'),
                'phone' => '1234567890',
                'address' => '123 Craft Street, Art City',
                'is_seller' => true
            ]
        );

        // Sample products
        $products = [
            [
                'name' => 'Craft Bottle',
                'description' => 'Beautiful handcrafted decorative bottle with intricate design details.',
                'price' => 45.99,
                'category' => 'Home Decor',
                'stock' => 15,
                'image' => 'assets/images/bottle-craft.jpg'
            ],
            [
                'name' => 'Greeting Cards Set',
                'description' => 'Unique handmade greeting cards set with beautiful artwork and designs.',
                'price' => 24.99,
                'category' => 'Stationery',
                'stock' => 30,
                'image' => 'assets/images/cards.jpeg'
            ],
            [
                'name' => 'Christmas Cartoon Decor',
                'description' => 'Adorable Christmas cartoon decorative item, perfect for holiday season.',
                'price' => 18.99,
                'category' => 'Home Decor',
                'stock' => 50,
                'image' => 'assets/images/christmas-cartoon.jpeg'
            ],
            [
                'name' => 'Handmade Keychains',
                'description' => 'Set of colorful handmade keychains with various designs and patterns.',
                'price' => 14.99,
                'category' => 'Accessories',
                'stock' => 40,
                'image' => 'assets/images/keychains.jpeg'
            ],
            [
                'name' => 'Decorative Lamp',
                'description' => 'Unique handcrafted lamp with beautiful lighting effects.',
                'price' => 65.99,
                'category' => 'Lighting',
                'stock' => 10,
                'image' => 'assets/images/lamp.jpg'
            ],
            [
                'name' => 'Wooden Pen Stand',
                'description' => 'Elegant wooden pen stand for organizing your desk accessories.',
                'price' => 22.99,
                'category' => 'Office Supplies',
                'stock' => 25,
                'image' => 'assets/images/pen-stand.jpeg'
            ],
            [
                'name' => 'Decorative Photo Frame',
                'description' => 'Beautiful handcrafted photo frame with premium finish.',
                'price' => 29.99,
                'category' => 'Home Decor',
                'stock' => 20,
                'image' => 'assets/images/photo-frame.webp'
            ],
            [
                'name' => 'Soft Pillow Cover',
                'description' => 'Comfortable and stylish handmade pillow cover with beautiful pattern.',
                'price' => 26.99,
                'category' => 'Home Decor',
                'stock' => 35,
                'image' => 'assets/images/pillow-cover.jpeg'
            ],
            [
                'name' => 'Premium Pillow Cover',
                'description' => 'Premium quality handwoven pillow cover with elegant design.',
                'price' => 35.99,
                'category' => 'Home Decor',
                'stock' => 25,
                'image' => 'assets/images/pillow-cover.jpg'
            ],
            [
                'name' => 'Handmade Plant Pot',
                'description' => 'Decorative handmade clay plant pot, perfect for indoor plants.',
                'price' => 22.99,
                'category' => 'Home Decor',
                'stock' => 40,
                'image' => 'assets/images/plant-pot-handmade.webp'
            ],
        ];

        foreach ($products as $product) {
            Product::create([
                ...$product,
                'seller_id' => $seller->id
            ]);
        }
    }
}

