<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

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
            'name' => 'Owner',
            'email' => 'owner@rentalps.id',
            'password' => Hash::make('owner123'),
            'peran' => 'owner',
            'aktif' => true,
        ]);

        
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@rentalps.id',
            'password' => Hash::make('admin123'),
            'peran' => 'admin',
            'aktif' => true,
        ]);
    }
}
