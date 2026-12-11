<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Table;
use App\Models\Blog;
use App\Models\Message;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Clear all existing data in correct order (respecting foreign keys)
        Menu::query()->delete();
        Category::query()->delete();
        Table::query()->delete();
        Blog::query()->delete();
        Message::query()->delete();
        User::query()->delete();

        // Create one admin account with basic fields
        User::create([
            'name' => 'Admin',
            'email' => 'admin@ayankyite.com',
            'password' => bcrypt('admin123'),
            'phone' => '09-123456789',
            'address' => 'Yangon, Myanmar',
            'role' => 'admin',
        ]);

        // Create categories
        $categories = [
            ['name' => 'Appetizer', 'description' => 'Start your meal with our delicious appetizers'],
            ['name' => 'Main Dish', 'description' => 'Our signature main dishes'],
            ['name' => 'Dessert', 'description' => 'Sweet endings to your meal'],
            ['name' => 'Drink', 'description' => 'Refreshing beverages'],
        ];

        foreach ($categories as $categoryData) {
            Category::create($categoryData);
        }

        // Create menu items
        $menus = [
            [
                'category_id' => 1,
                'name' => 'Spring Rolls',
                'description' => 'Fresh vegetables wrapped in rice paper',
                'price' => 2500,
                'status' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'Fried Rice',
                'description' => 'Delicious fried rice with vegetables and meat',
                'price' => 3500,
                'status' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'Ice Cream',
                'description' => 'Homemade vanilla ice cream',
                'price' => 1500,
                'status' => true,
            ],
            [
                'category_id' => 4,
                'name' => 'Lemon Tea',
                'description' => 'Refreshing lemon tea',
                'price' => 800,
                'status' => true,
            ],
        ];

        foreach ($menus as $menuData) {
            Menu::create($menuData);
        }

        // Seed messages
        $this->call([
            MessageSeeder::class,
        ]);

        echo "Database reset complete! Admin account created:\n";
        echo "Email: admin@ayankyite.com\n";
        echo "Password: admin123\n";
        echo "Categories, menu items, and messages created successfully!\n";
    }
}
