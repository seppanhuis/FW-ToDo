<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Werk', 'color' => '#3b82f6'],
            ['name' => 'Persoonlijk', 'color' => '#10b981'],
            ['name' => 'Studie', 'color' => '#f59e0b'],
            ['name' => 'Hobby', 'color' => '#8b5cf6'],
            ['name' => 'Huishouden', 'color' => '#ef4444'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
