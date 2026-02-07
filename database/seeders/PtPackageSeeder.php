<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PtPackage;

class PtPackageSeeder extends Seeder
{
    public function run(): void
    {
        PtPackage::insert([
            [
                'name' => '3 Sesi PT',
                'total_sessions' => 3,
                'price' => 120000,
                'created_at' => now()
            ],
            [
                'name' => '6 Sesi PT',
                'total_sessions' => 6,
                'price' => 220000,
                'created_at' => now()
            ],
            [
                'name' => '12 Sesi PT',
                'total_sessions' => 12,
                'price' => 400000,
                'created_at' => now()
            ],
        ]);
    }
}
