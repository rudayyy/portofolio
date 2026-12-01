<?php

/*
|--------------------------------------------------------------------------
| Data Portofolio
|--------------------------------------------------------------------------
| Semua isi website diambil dari file ini (tanpa database).
| Untuk mengubah isi: edit file ini, commit, lalu push ke GitHub,
| Vercel akan otomatis deploy ulang.
*/

return [

    'profil' => [
        ['key' => 'Nama Lengkap', 'value' => 'Rudianto'],
        ['key' => 'Kelas',        'value' => 'TI23A'],
        ['key' => 'Prodi',        'value' => 'Teknik Informatika'],
        ['key' => 'Angkatan',     'value' => '2023'],
        ['key' => 'Semester',     'value' => '7'],
        ['key' => 'Status',       'value' => 'Aktif'],
    ],

    /*
    | Kontak & sosial media. Kosongkan ('') untuk menyembunyikan.
    | 'cv' = path file di folder public, contoh 'files/cv-rudianto.pdf'.
    */
    'contact' => [
        'email'     => 'rudaayyy07@gmail.com',
        'instagram' => 'https://instagram.com/rudaayy_',
        'tiktok'    => 'https://www.tiktok.com/@ohiyalupaaa_',
        'github'    => 'https://github.com/rudayyy',
        'linkedin'  => '',
        'whatsapp'  => '', // format: 628xxxxxxxxxx
        'location'  => 'Cirebon, Jawa Barat',
        'cv'        => '',
    ],

    // Hobi di luar coding (ditampilkan di bawah Pendidikan)
    'hobi' => [
        'Gaming',
        'Berpetualang',
        'Mendengarkan Musik',
        'Sepak Bola',
    ],

    // 'icon' = nama ikon dari devicon.dev (folder/nama-file tanpa .svg)
    'skills' => [
        ['name' => 'HTML / CSS',    'cat' => 'Frontend Core',        'icon' => 'html5/html5-original'],
        ['name' => 'PHP / Laravel', 'cat' => 'Backend Framework',    'icon' => 'laravel/laravel-original'],
        ['name' => 'Livewire',      'cat' => 'Laravel Full-stack',   'icon' => 'livewire/livewire-original'],
        ['name' => 'Tailwind CSS',  'cat' => 'CSS Framework',        'icon' => 'tailwindcss/tailwindcss-original'],
        ['name' => 'MySQL',         'cat' => 'Relational Database',  'icon' => 'mysql/mysql-original'],
        ['name' => 'JavaScript',    'cat' => 'Programming Language', 'icon' => 'javascript/javascript-original'],
        ['name' => 'Alpine.js',     'cat' => 'JavaScript Framework', 'icon' => 'alpinejs/alpinejs-original'],
        ['name' => 'Python',        'cat' => 'Scripting & Data',     'icon' => 'python/python-original'],
        ['name' => 'Git / GitHub',  'cat' => 'Version Control',      'icon' => 'git/git-original'],
    ],

    // Pengalaman kerja / PKL / magang (terbaru di atas)
    'experiences' => [
        [
            'role'   => 'Pengembang Aplikasi Web',
            'org'    => 'BPS Kabupaten Cirebon',
            'type'   => 'PKL',
            'period' => 'Okt – Nov 2026',
            'desc'   => 'Ditempatkan bergantian di beberapa bagian kantor, lalu membangun aplikasi internal dari kebutuhan yang saya temui langsung.',
            'points' => [
                'Membangun Pelacak SPJ untuk memantau pengajuan dari tim sampai dana cair, melalui 5 tahap persetujuan.',
                'Mencocokkan status pencairan secara otomatis dari laporan SAKTI.',
                'Merancang hak akses untuk 7 peran, dari tim hingga kepala kantor.',
                'Menjaga kualitas kode dengan 160 tes otomatis.',
            ],
            'tags'   => ['Laravel', 'Livewire', 'Alpine.js', 'Tailwind CSS', 'MySQL'],
        ],
    ],

    'educations' => [
        [
            'year'    => '2023 – Sekarang',
            'school'  => 'Universitas Muhammadiyah Cirebon',
            'major'   => 'S1 Teknik Informatika',
            'desc'    => 'Mendalami rekayasa perangkat lunak, basis data, dan pengembangan web, lalu menerapkannya langsung lewat proyek kuliah, KKM, dan PKL.',
            'icon'    => '🎓',
            'current' => true,
        ],
        [
            'year'    => '2019 – 2022',
            'school'  => 'SMKN 1 Kota Cirebon',
            'major'   => 'Teknik Instalasi Tenaga Listrik',
            'desc'    => 'Belajar instalasi panel, membaca wiring diagram, dan melacak gangguan pada sistem tenaga listrik.',
            'icon'    => '🏫',
            'current' => false,
        ],
    ],

    // Mata kuliah yang paling relevan (tanpa nilai)
    'courses' => [
        ['name' => 'Pemrograman Web',            'sks' => 3],
        ['name' => 'Pemrograman Visual',         'sks' => 3],
        ['name' => 'Sistem Informasi',           'sks' => 3],
        ['name' => 'Big Data',                   'sks' => 3],
        ['name' => 'Pengamanan Sistem Komputer', 'sks' => 3],
        ['name' => 'Jaringan Komputer',          'sks' => 3],
        ['name' => 'Sistem Media Interaktif',    'sks' => 3],
        ['name' => 'Computer Vision',            'sks' => 3],
    ],

    // Total seluruh proyek yang pernah dikerjakan (untuk statistik). Daftar di bawah hanya yang terpilih.
    'project_total' => 15,

    'projects' => [
        [
            'title'   => 'Pelacak SPJ',
            'context' => 'PKL · BPS Kabupaten Cirebon',
            'cat'     => 'web',
            'icon'    => '',
            'desc'    => 'Pegawai bisa melihat posisi SPJ dari pengajuan sampai dana cair, dengan persetujuan bertahap dan sinkronisasi laporan SAKTI.',
            'tags'    => ['Laravel', 'Livewire', 'Tailwind', 'MySQL'],
            'year'    => '2026',
            'link'  => '',
            'image' => 'images/projects/pelacak-spj-bps.webp', // hanya halaman login (diizinkan), tanpa data asli
        ],
        [
            'title'   => 'SIKART',
            'context' => 'Tugas Kuliah · Pemrograman Web Lanjut',
            'cat'     => 'web',
            'icon'    => '',
            'desc'    => 'Mencatat iuran warga, pemasukan, dan pengeluaran RT. Laporan dan grafik arus kas tersusun otomatis.',
            'tags'    => ['Laravel', 'MySQL', 'Chart.js', 'JavaScript'],
            'year'    => '2026',
            'link'  => '',
            'image' => 'images/projects/sikart.webp',
            'focus' => 'center 55%', // geser supaya baris statistik di screenshot tidak terpotong
        ],
        [
            'title'   => 'CineTicket',
            'context' => 'Tugas Kuliah · Pemrograman Web',
            'cat'     => 'web',
            'icon'    => '',
            'desc'    => 'Kasir bioskop dari pilih jadwal dan kursi, tambah makanan & minuman, sampai pembayaran dan laporan penjualan.',
            'tags'    => ['PHP Native', 'MySQL', 'Bootstrap', 'Chart.js'],
            'year'    => '2025',
            'link'    => '',
            'image'   => 'images/projects/cineticket.webp',
        ],
        [
            'title'   => 'Inventaris Kantor',
            'context' => 'Tugas Kelompok · Pemrograman Web',
            'cat'     => 'web',
            'icon'    => '',
            'desc'    => 'Peminjaman barang dan ruang kantor dengan alur persetujuan dan pengembalian. Saya memegang seluruh frontend-nya.',
            'tags'    => ['Bootstrap', 'JavaScript', 'PHP Native', 'MySQL'],
            'year'    => '2026',
            'link'    => '',
            'image'   => 'images/projects/inventaris-kantor.webp',
        ],
        [
            'title'   => 'SIAKAD SMP',
            'context' => 'Tugas Kelompok · Metode Penelitian',
            'cat'     => 'web',
            'icon'    => '',
            'desc'    => 'Sistem akademik SMP untuk admin, guru, dan siswa: nilai, absensi, jadwal, dan rapor. Bagian saya: backend.',
            'tags'    => ['PHP Native', 'MySQL', 'Bootstrap', 'DataTables'],
            'year'    => '2026',
            'link'    => '',
            'image'   => 'images/projects/siakad-smp.webp', // halaman login, foto latar diburamkan
            'focus'   => 'center 50%',
        ],
        [
            'title'   => 'Deadline Reminder',
            'context' => 'Tugas Individu · Pemrograman Web',
            'cat'     => 'web',
            'icon'    => '',
            'desc'    => 'Pengingat tugas kuliah. Dosen membuat tugas, mahasiswa mengumpulkan file sebelum batas waktu.',
            'tags'    => ['PHP Native', 'MySQL', 'Bootstrap', 'JavaScript'],
            'year'    => '2025',
            'link'    => '',
            'image'   => 'images/projects/deadline-reminder.webp',
        ],
        [
            'title'   => 'Website Desa Kertawangun',
            'context' => 'KKM · Desa Kertawangun',
            'cat'     => 'web',
            'icon'    => '',
            'desc'    => 'Website resmi desa: layanan surat, katalog UMKM, dan transparansi APBDes. Sempat dikelola langsung oleh perangkat desa.',
            'tags'    => ['Laravel', 'Tailwind', 'Alpine.js', 'MySQL'],
            'year'    => '2026',
            'link'  => '',
            'image' => 'images/projects/website-desa-kertawangun.webp',
        ],
        [
            'title'   => 'Portfolio Website',
            'context' => 'Personal',
            'cat'     => 'web',
            'icon'    => '',
            'desc'    => 'Website yang sedang kamu lihat ini. Ringan, tanpa database server, dan dirilis lewat GitHub ke Vercel.',
            'tags'    => ['Laravel', 'Blade', 'CSS', 'JavaScript'],
            'year'    => '2026',
            'link'  => 'https://portofolio-eight-eta-64.vercel.app', // ganti ke domain .com kalau sudah dipasang
            'image' => 'images/projects/portfolio-website.webp',
        ],
    ],

];
