<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'img' => 'https://m.media-amazon.com/images/I/71w+q9Zl3sL._AC_SX679_.jpg',
                'brand' => 'Apple',
                'title' => 'Apple iPhone 14 Pro Max (128GB) - Deep Purple',
                'rating' => 4.8,
                'reviews' => 12345,
                'sellPrice' => 1099.99,
                'orders' => 5000,
                'mrp' => 1199.99,
                'discount' => 8,
                'category' => 'Mobiles',
            ],
            [
                'img' => 'https://m.media-amazon.com/images/I/71w+q9Zl3sL._AC_SX679_.jpg',
                'brand' => 'Samsung',
                'title' => 'Samsung Galaxy S23 Ultra (256GB) - Phantom Black',
                'rating' => 4.7,
                'reviews' => 9876,
                'sellPrice' => 1199.99,
                'orders' => 4500,
                'mrp' => 1299.99,
                'discount' => 8,
                'category' => 'Mobiles',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
