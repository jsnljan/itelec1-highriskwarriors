<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Phone Repair', 'description' => 'Repairs for smartphones and tablets.'],
            ['name' => 'Laptop Repair', 'description' => 'Hardware repairs and upgrades for laptops.'],
            ['name' => 'Desktop Repair', 'description' => 'Repairs and upgrades for desktop computers.'],
            ['name' => 'Software and Data', 'description' => 'Operating system, virus removal, and data services.'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
