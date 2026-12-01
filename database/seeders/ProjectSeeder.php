<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            [
                'title' => 'Portfolio Website',
                'cat'   => 'web',
                'icon'  => '🌐',
                'desc'  => 'Website portfolio pribadi yang dibangun dengan Laravel dan Blade Templating Engine. Menampilkan data diri, riwayat pendidikan, dan proyek.',
                'tags'  => ['Laravel', 'PHP', 'Blade', 'CSS'],
                'year'  => '2024',
                'link'  => '#',
            ],
            [
                'title' => 'Sistem Manajemen Tugas',
                'cat'   => 'web',
                'icon'  => '📋',
                'desc'  => 'Aplikasi web untuk mengelola tugas perkuliahan dengan fitur kategori, deadline, dan notifikasi.',
                'tags'  => ['PHP', 'MySQL', 'Bootstrap'],
                'year'  => '2024',
                'link'  => '#',
            ],
            [
                'title' => 'Aplikasi Catatan Harian',
                'cat'   => 'mobile',
                'icon'  => '📱',
                'desc'  => 'Aplikasi mobile sederhana untuk mencatat kegiatan harian dengan fitur reminder dan kategori warna.',
                'tags'  => ['Java', 'Android', 'SQLite'],
                'year'  => '2023',
                'link'  => '',
            ],
            [
                'title' => 'UI Kit Dashboard',
                'cat'   => 'desain',
                'icon'  => '🎨',
                'desc'  => 'Koleksi komponen UI untuk dashboard admin yang clean dan konsisten, dibuat menggunakan Figma.',
                'tags'  => ['Figma', 'UI/UX', 'Design System'],
                'year'  => '2024',
                'link'  => '#',
            ],
            [
                'title' => 'Kalkulator Nilai IPK',
                'cat'   => 'web',
                'icon'  => '🧮',
                'desc'  => 'Kalkulator sederhana berbasis web untuk menghitung IPK mahasiswa secara otomatis.',
                'tags'  => ['HTML', 'CSS', 'JavaScript'],
                'year'  => '2023',
                'link'  => '#',
            ],
            [
                'title' => 'Script Otomasi Data',
                'cat'   => 'other',
                'icon'  => '🤖',
                'desc'  => 'Script Python untuk mengotomasi pengolahan data CSV dan menghasilkan laporan dalam format Excel.',
                'tags'  => ['Python', 'Pandas', 'OpenPyXL'],
                'year'  => '2024',
                'link'  => '',
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}
