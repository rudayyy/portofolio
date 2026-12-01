<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            ['name' => 'Pemrograman Web Lanjut',                        'sks' => 3, 'grade' => 'A'],
            ['name' => 'Kecerdasan Komputasional',                      'sks' => 3, 'grade' => 'A'],
            ['name' => 'Analisis & Perancangan Berorientasi Objek',     'sks' => 3, 'grade' => 'AB'],
            ['name' => 'Pemrograman Visual',                            'sks' => 3, 'grade' => 'B'],
            ['name' => 'Pengamanan Sistem Komputer',                    'sks' => 3, 'grade' => 'A'],
            ['name' => 'Etika Profesi',                                 'sks' => 2, 'grade' => 'AB'],
            ['name' => 'Sistem Paralel & Terdistribusi',                'sks' => 3, 'grade' => 'A'],
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}
