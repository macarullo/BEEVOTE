<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // All test data is now centralized for consistency
        $this->call(DemoElectionSeeder::class);
        $this->call(PageantDemoSeeder::class);
    }
}
