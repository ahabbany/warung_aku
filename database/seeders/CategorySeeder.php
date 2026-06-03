<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Snack', 'description' => 'Aneka camilan dan makanan ringan', 'is_active' => true],
            ['name' => 'Minuman', 'description' => 'Minuman segar dan kemasan', 'is_active' => true],
            ['name' => 'Sembako', 'description' => 'Sembilan bahan pokok', 'is_active' => true],
            ['name' => 'Makanan Ringan', 'description' => 'Makanan ringan praktis', 'is_active' => true],
            ['name' => 'Kebutuhan Rumah Tangga', 'description' => 'Perlengkapan rumah tangga', 'is_active' => true],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
