<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::truncate();
        $products = [
            [
                'name' => 'Royal Gold Necklace',
                'price' => 375000.00,
                'category' => 'Necklace',
                'weight_g' => 25.5,
                'image' => 'https://images.unsplash.com/photo-1599643478518-17488fbbcd75?q=80&w=2574&auto=format&fit=crop',
            ],
            [
                'name' => 'Diamond Stud Earrings',
                'price' => 135000.00,
                'category' => 'Earring',
                'weight_g' => 5.2,
                'image' => 'https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?q=80&w=2574&auto=format&fit=crop',
            ],
            [
                'name' => 'Antique Gold Bangle',
                'price' => 255000.00,
                'category' => 'Bangle',
                'weight_g' => 18.0,
                'image' => 'https://images.unsplash.com/photo-1611591437281-460bfbe1220a?q=80&w=2574&auto=format&fit=crop',
            ],
            [
                'name' => 'Wedding Gold Ring',
                'price' => 105000.00,
                'category' => 'Ring',
                'weight_g' => 8.5,
                'image' => 'https://images.unsplash.com/photo-1605100804763-247f67b3557e?q=80&w=2574&auto=format&fit=crop',
            ],
            [
                'name' => 'Pearl Drop Pendant',
                'price' => 66000.00,
                'category' => 'Pendant',
                'weight_g' => 4.0,
                'image' => 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?q=80&w=2574&auto=format&fit=crop',
            ],
            [
                'name' => 'Traditional Rani Haar',
                'price' => 750000.00,
                'category' => 'Necklace',
                'weight_g' => 55.0,
                'image' => 'https://images.unsplash.com/photo-1574406280735-351fc1a7c5e0?q=80&w=2551&auto=format&fit=crop',
            ]
        ];

        foreach ($products as $p) {
            Product::create([
                'name' => $p['name'],
                'slug' => Str::slug($p['name']),
                'description' => 'A beautiful handcrafted Piece of jewelry for special occasions.',
                'price' => $p['price'],
                'image' => $p['image'],
                'category' => $p['category'],
                'weight_g' => $p['weight_g'],
                'purity' => '22k',
            ]);
        }

        // Add Gold Bars
        $goldBars = [
            ['name' => 'Investment Gold Bar 1g', 'weight' => 1.0, 'img' => 'https://images.unsplash.com/photo-1610375461246-83df859d849d?q=80&w=2670&auto=format&fit=crop'],
            ['name' => 'Standard Gold Bar 5g', 'weight' => 5.0, 'img' => 'https://images.unsplash.com/photo-1582139329536-e7284fece509?q=80&w=2680&auto=format&fit=crop'],
            ['name' => 'Premium Gold Bar 10g', 'weight' => 10.0, 'img' => 'https://images.unsplash.com/photo-1618403088890-3d9ff094571e?q=80&w=2612&auto=format&fit=crop'],
            ['name' => 'Swiss Mint Gold Bar 50g', 'weight' => 50.0, 'img' => 'https://images.unsplash.com/photo-1633158829585-23bb8f625673?q=80&w=2670&auto=format&fit=crop'],
            ['name' => 'Pure Gold Bar 100g', 'weight' => 100.0, 'img' => 'https://images.unsplash.com/photo-1590408542943-41f3d875323a?q=80&w=2574&auto=format&fit=crop'],
        ];

        foreach ($goldBars as $gb) {
            Product::create([
                'name' => $gb['name'],
                'slug' => Str::slug($gb['name']) . '-' . rand(100, 999),
                'description' => 'Certified 24k Pure Gold Bar for investment purposes.',
                'price' => $gb['weight'] * 15000 + rand(500, 2000), // Random realistic price logic
                'image' => $gb['img'],
                'category' => 'Gold Bar',
                'weight_g' => $gb['weight'],
                'purity' => '24k',
            ]);
        }

        // Add Silver Bars
        $silverBars = [
            ['name' => 'Compact Silver Bar 10g', 'weight' => 10.0, 'img' => 'https://images.unsplash.com/photo-1610375461246-83df859d849d?q=80&w=2670&auto=format&fit=crop'], // Reusing some relevant ones or searching better
            ['name' => 'Investment Silver Bar 50g', 'weight' => 50.0, 'img' => 'https://images.unsplash.com/photo-1590408539951-447abb17d3b3?q=80&w=2574&auto=format&fit=crop'],
            ['name' => 'Standard Silver Bar 100g', 'weight' => 100.0, 'img' => 'https://images.unsplash.com/photo-1618403088890-3d9ff094571e?q=80&w=2612&auto=format&fit=crop'],
            ['name' => 'Master Silver Bar 500g', 'weight' => 500.0, 'img' => 'https://images.unsplash.com/photo-1651155093740-4ca87d6092b7?q=80&w=2574&auto=format&fit=crop'],
            ['name' => 'Kilogram Silver Bar', 'weight' => 1000.0, 'img' => 'https://images.unsplash.com/photo-1651155100010-85f26af50f0e?q=80&w=2574&auto=format&fit=crop'],
        ];

        foreach ($silverBars as $sb) {
            Product::create([
                'name' => $sb['name'],
                'slug' => Str::slug($sb['name']) . '-' . rand(100, 999),
                'description' => 'Fine Silver bar .999 purity. Perfect for long-term investment.',
                'price' => $sb['weight'] * 250 + rand(100, 500), // Random realistic price logic for silver
                'image' => $sb['img'],
                'category' => 'Silver Bar',
                'weight_g' => $sb['weight'],
                'purity' => '999 Fine',
            ]);
        }
    }
}
