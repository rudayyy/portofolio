<?php

namespace Database\Seeders;

use App\Models\Profil;
use Illuminate\Database\Seeder;

class ProfilSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $profils = [
            ['key' => 'Nama Lengkap', 'value' => 'Rudianto'],
            ['key' => 'NIM',          'value' => ''],
            ['key' => 'Kelas',        'value' => 'TI23A'],
            ['key' => 'Prodi',        'value' => 'Teknik Informatika'],
            ['key' => 'Angkatan',     'value' => '2023'],
            ['key' => 'Status',       'value' => 'Aktif'],
        ];

        foreach ($profils as $profil) {
            Profil::create($profil);
        }
    }
}
