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
                'name' => 'Wireless Headphones',
                'description' => 'High-quality wireless headphones with noise cancellation.',
                'price' => 1999.00,
                'stock' => 50
            ],
            [
                'name' => 'Sports Shoes',
                'description' => 'Comfortable running shoes designed for daily use.',
                'price' => 2999.00,
                'stock' => 30
            ],
            [
                'name' => 'Smart Watch',
                'description' => 'Track your fitness and stay connected with notifications.',
                'price' => 3999.00,
                'stock' => 20
            ],
            [
                'name' => 'Bluetooth Speaker',
                'description' => 'Portable speaker with excellent sound quality.',
                'price' => 1499.00,
                'stock' => 40
            ],
            [
                'name' => 'Laptop Bag',
                'description' => 'Durable and stylish laptop bag for daily travel.',
                'price' => 899.00,
                'stock' => 60
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
