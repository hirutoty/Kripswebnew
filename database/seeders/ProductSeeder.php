<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Krispkuyy Matcha',
            'description' => 'Pisang krispi renyah dibalut dengan lelehan cokelat rasa matcha premium.',
            'price' => 15000.00,
            'image' => 'images/matcha.jpg',
        ]);

        Product::create([
            'name' => 'Krispkuyy Stroberi',
            'description' => 'Perpaduan sempurna pisang krispi dengan saus stroberi yang manis dan menyegarkan.',
            'price' => 15000.00,
            'image' => 'images/stroberi.jpg',
        ]);

        Product::create([
            'name' => 'Krispkuyy Cokelat',
            'description' => 'Nikmati klasik yang tak pernah salah, pisang krispi dengan lumuran cokelat tebal.',
            'price' => 15000.00,
            'image' => 'images/cokelat.jpg',
        ]);
    }
}