<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/** The website's own content comes with the migrations, so only demo data is seeded. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(DemoSeeder::class);
    }
}
