<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DepartmentAndCategorySeeder::class,
            UserSeeder::class,
            SampleComplaintSeeder::class,
        ]);
    }
}
