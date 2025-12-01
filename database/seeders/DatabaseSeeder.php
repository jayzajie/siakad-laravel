<?php

namespace Database\Seeders;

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
        // Seed in correct order due to foreign key constraints
        $this->call([
            RoleSeeder::class,
            JurusanSeeder::class,
            MataPelajaranSeeder::class,
            TahunAjaranSeeder::class,
            KelasSeeder::class,
            UserSeeder::class,
        ]);
    }
}
