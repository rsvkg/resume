<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ThemeSeeder::class,
            DemoPortfolioSeeder::class,
            CareerMarketSeeder::class,
        ]);
    }
}
