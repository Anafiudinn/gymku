<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MembershipPackage;

class MembershipPackageSeeder extends Seeder
{
    public function run(): void
    {
        MembershipPackage::insert([
            [
                'name' => '1 Bulan',
                'duration_days' => 30,
                'price' => 150000,
                'created_at' => now()
            ],
            [
                'name' => '3 Bulan',
                'duration_days' => 90,
                'price' => 400000,
                'created_at' => now()
            ],
            [
                'name' => '6 Bulan',
                'duration_days' => 180,
                'price' => 750000,
                'created_at' => now()
            ],
        ]);
    }
}
