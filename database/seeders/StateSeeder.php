<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\State;

class StateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $states = [
            'Gujrat',
            'Punjab',
            'Delhi',
            'Rajasthan',
            'Maharastra'
        ];
        foreach ($states as $key => $value) {
            State::create([
                'state' => $value
            ]);
        }
    }
}
