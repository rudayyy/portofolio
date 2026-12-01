<?php

namespace Database\Seeders;

use App\Models\Education;
use Illuminate\Database\Seeder;

class EducationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $educations = [
            [
                'year'    => '2023 — Sekarang',
                'school'  => 'Universitas Muhammadiyah Cirebon',
                'major'   => 'S1 Teknik Informatika',
                'desc'    => 'Mempelajari dasar-dasar ilmu komputer, pengembangan perangkat lunak, basis data, jaringan komputer, dan kecerdasan buatan. Aktif dalam organisasi Himpunan Mahasiswa Teknik Informatika.',
                'icon'    => '🎓',
                'current' => true,
            ],
            [
                'year'    => '2019 — 2022',
                'school'  => 'SMKN 1 Kota Cirebon',
                'major'   => 'TITL (Teknik Instalasi Tenaga Listrik)',
                'desc'    => 'Menempuh pendidikan vokasi di bidang kelistrikan, mempelajari instalasi panel listrik, wiring diagram, dan troubleshooting sistem tenaga. Di sinilah awal ketertarikan saya pada logika sistem dan pemecahan masalah teknis.',
                'icon'    => '🏫',
                'current' => false,
            ],
            [
                'year'    => '2016 — 2019',
                'school'  => 'SMPN 11 Kota Cirebon',
                'major'   => 'Sekolah Menengah Pertama',
                'desc'    => 'Menyelesaikan pendidikan dasar tingkat menengah pertama dengan prestasi akademik yang baik.',
                'icon'    => '📚',
                'current' => false,
            ],
            [
                'year'    => '2010 — 2016',
                'school'  => 'SDN 2 Kepongpongan',
                'major'   => 'Sekolah Dasar',
                'desc'    => 'Menyelesaikan pendidikan dasar dengan predikat lulusan terbaik.',
                'icon'    => '✏️',
                'current' => false,
            ],
        ];

        foreach ($educations as $education) {
            Education::create($education);
        }
    }
}
