<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\GstRate;

class GstRateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rate = [5, 12, 18, 28];
        foreach ($rate as $key => $value) {
            GstRate::firstOrCreate(
                ['rate' => $value],
                ['label' => $value . '%']
            );
        }
    }
}
