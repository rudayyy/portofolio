<?php

namespace Database\Seeders;

use App\Models\Hobi;
use Illuminate\Database\Seeder;

class HobiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hobis = [
            'Web Development',
            'UI/UX Design',
            'Gaming',
            'Membaca',
            'Open Source',
            'Machine Learning',
        ];

        foreach ($hobis as $hobi) {
            Hobi::create(['name' => $hobi]);
        }
    }
}
