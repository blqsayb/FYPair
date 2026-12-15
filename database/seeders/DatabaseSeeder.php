<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            PastFypProjectSeeder::class,
            MilestoneSeeder::class,
            DemoActivitySeeder::class,
            AvatarSeeder::class,
        ]);
    }
}
