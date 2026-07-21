<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin ExploreID',
            'username' => 'admin',
            'email' => 'admin@exploreid.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Run other seeders
        $this->call([
            ProvinceSeeder::class,
            CategorySeeder::class,
            DestinationSeeder::class,
        ]);
    }
}
