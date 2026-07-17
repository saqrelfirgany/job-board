<?php

namespace Database\Seeders;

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
        // Order matters: tags must exist before posts attach them.
        $this->call([
            UserSeeder::class,
            TagSeeder::class,
            PostSeeder::class,
        ]);
    }
}
