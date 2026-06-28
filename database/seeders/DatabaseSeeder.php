<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Database\Factories\CategoryFactory;
use Database\Factories\ProductFactory;
use Database\Factories\HotelFactory;
use App\Models\Category;
use App\Models\Product;
use App\Models\Hotel;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        // $this->call([
        //     RolesSeeder::class,
        //     PermissionsSeeder::class,
        // ]);


        // $user = User::firstOrCreate([
        //     'name' => 'Super Admin',
        //     'email' => 'super-admin@alwasef.com',
        //     'password' => Hash::make('123456789'),
        // ]);
        // $user->assignRole('super-admin');

        Category::factory(10)->create();
        Product::factory(10)->active()->create();
        Hotel::factory(10)->active()->create();
    }
}
