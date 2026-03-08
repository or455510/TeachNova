<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Products;
use App\Models\reviews;
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

User::factory()->create([
    'name' => 'Test User',
    'email' => 'test@example.com',
]);
for ($i = 1; $i <= 5; $i++) {
    Category::create([
        'name' => "Category $i",
        'is_active' => true,
    ]);
}
for ($i = 1; $i <= 5; $i++) {
    Products::create([
        'name' => "Product $i",
        'description' => "Description for Product $i",
        'price' => rand(10, 100),
        'stock' => rand(1, 50),
        'main_image' => "https://via.placeholder.com/150",
        'is_active' => true,
        'category_id' => rand(1, 5),

    ]);
}
for ($i = 1; $i <= 5; $i++) {
    reviews::create([
        'name' => "Review $i",
        'email' => "review-$i@example.com",
        'product_id' => rand(1, 5),
        'content' => "Content for Review $i",
    ]);
}

    }
}
