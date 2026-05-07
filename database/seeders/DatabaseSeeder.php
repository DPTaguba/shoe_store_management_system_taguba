<?php

namespace Database\Seeders;

use App\Models\ShoeProduct;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@shoestore.test',
        ]);

        User::factory()->create([
            'name' => 'Juan Dela Cruz',
            'email' => 'juan@shoestore.test',
        ]);

        User::factory()->create([
            'name' => 'Maria Santos',
            'email' => 'maria@shoestore.test',
        ]);

        ShoeProduct::insert([
            [
                'name' => 'Street Runner X1',
                'brand' => 'StrideLab',
                'category' => 'Running Shoes',
                'size' => 9.0,
                'color' => 'Black',
                'stock_quantity' => 12,
                'price' => 3299.00,
                'description' => 'Lightweight running shoes for daily training.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Metro Classic',
                'brand' => 'Urban Sole',
                'category' => 'Formal Shoes',
                'size' => 8.5,
                'color' => 'Brown',
                'stock_quantity' => 6,
                'price' => 4199.00,
                'description' => 'Classic leather pair suited for office wear.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Trail Guard',
                'brand' => 'PeakStep',
                'category' => 'Boots',
                'size' => 10.0,
                'color' => 'Olive',
                'stock_quantity' => 4,
                'price' => 4899.00,
                'description' => 'Durable boots for rugged terrain and wet weather.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
