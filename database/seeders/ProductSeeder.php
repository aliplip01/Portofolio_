<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'name' => 'iPhone 15 Pro',
                'price' => 18999000,
                'description' => 'Apple flagship smartphone with A17 Pro chip.',
                'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9'
            ],
            [
                'name' => 'Mechanical Keyboard',
                'price' => 899000,
                'description' => 'RGB mechanical keyboard for gaming and productivity.',
                'image' => 'https://images.unsplash.com/photo-1511467687858-23d96c32e4ae'
            ],
            [
                'name' => 'Gaming Mouse',
                'price' => 499000,
                'description' => 'High precision wireless gaming mouse.',
                'image' => 'https://images.unsplash.com/photo-1527814050087-3793815479db'
            ],
            [
                'name' => 'MacBook Air M2',
                'price' => 17999000,
                'description' => 'Thin and powerful laptop with Apple M2 chip.',
                'image' => 'https://images.unsplash.com/photo-1517336714739-489689fd1ca8'
            ],
            [
                'name' => 'AirPods Pro',
                'price' => 3499000,
                'description' => 'Wireless earbuds with active noise cancellation.',
                'image' => 'https://images.unsplash.com/photo-1606229365485-93a3b8ee0385'
            ]
        ]);
    }
}
