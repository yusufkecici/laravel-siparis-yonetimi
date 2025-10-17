<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Branch;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Ana Yönetici',
            'role' => 'admin',
            'email' => 'admin@sistem.com',
            'password' => Hash::make('password'),
        ]);

        Branch::factory(5)->create()->each(function ($branch) {
            User::factory()->create([
                'name' => $branch->contact_person,
                'email' => $branch->email,
                'password' => Hash::make('password'),
                'branch_id' => $branch->id,
            ]);
        });

        $categories = collect([
            ['name' => 'Kalemler'],
            ['name' => 'Defterler'],
            ['name' => 'Boyalar ve Fırçalar'],
            ['name' => 'Ofis Malzemeleri'],
            ['name' => 'Kağıt Ürünleri'],
            ['name' => 'Sanatsal Malzemeler'],
        ])->map(function ($category) {
            return Category::create($category);
        });

        // ADDED: Logic to assign random box sizes
        Product::factory(50)->create()->each(function ($product) use ($categories) {
            $product->category_id = $categories->random()->id;
            // Assign a random box size, e.g., 1, 10, 12, 24
            $product->items_per_box = [1, 10, 12, 24, 50][array_rand([1, 10, 12, 24, 50])];
            $product->save();
        });
    }
}