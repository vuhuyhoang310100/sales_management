<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // User and permission seeding
            RolesAndPermissionsSeeder::class,

            // Product-related seeding
            CategorySeeder::class,
            AttributeSeeder::class,
            ProductSeeder::class,
        ]);
    }
}