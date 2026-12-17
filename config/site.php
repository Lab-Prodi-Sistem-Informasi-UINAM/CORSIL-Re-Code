<?php
declare(strict_types=1);

return [
    'siteConfig' => [
        'brand' => 'CORSIL',
        'brandFull' => 'Center of Information Systems Laboratory',
        'tagline' => 'Pusat Pengembangan, Riset, dan Inovasi Sistem Informasi',
        'prodi' => 'Program Studi Sistem Informasi',
        'year' => date('Y'),
    ],

    'metrics' => [],

    'webList' => [
        [
            'title' => 'Web Praktikum',
            'desc' => 'Sistem Informasi Akademik untuk pengelolaan data mahasiswa, nilai, dan jadwal praktikum laboratorium.',
            'url' => 'https://prac.labsi.web.id',
            'tag' => 'Akademik',
            'img' => 'https://asset.labsi.web.id/LabSI.png',
        ],
        [
            'title' => 'Web Management Kebersihan Lab',
            'desc' => 'Sistem Pengelolaan, Pengecekan, Pelaporan terhadap kebersihan Laboratorium',
            'url' => 'https://bersih.labsi.web.id',
            'tag' => 'Akademik',
            'img' => 'https://asset.labsi.web.id/LabsiBersih.png',
        ],
        [
            'title' => 'Web Penelitian/Skripsi',
            'desc' => 'Sistem informasi untuk mendukung kegiatan penelitian dan penyusunan skripsi.',
            'url' => '?page=penelitian',
            'tag' => 'Riset',
            'img' => 'https://asset.labsi.web.id/LabsiBersih.png',
        ],
        [
            'title' => 'LabSI for Hosting',
            'desc' => 'Layanan hosting untuk mendukung kebutuhan website dan sistem informasi laboratorium.',
            'url' => '?page=hosting',
            'tag' => 'Hosting',
            'img' => 'https://asset.labsi.web.id/LabSI.png',
        ],
    ],

    'teamStructure' => [
        'head' => [
            'name' => 'Adhy Rizaldy S.Kom,. M.Kom.',
            'role' => 'Kepala Laboratorium',
            'img' => 'images/logo.jpeg',
            'desc' => 'Mengawasi seluruh operasional, strategi, dan visi pengembangan laboratorium.',
        ],
        'coordinators' => [],
        'assistants' => [
            'highlight' => [],
            'othersCount' => 0,
            'othersLabel' => 'asisten lab lainnya',
        ],
    ],

    'facilities' => [
        [
            'name' => 'Lab 401',
            'img' => 'https://picsum.photos/seed/lab-utama/800/500.jpg',
            'items' => ['40 Unit PC Core i7', 'Monitor 24" Full HD', 'Proyektor Interaktif', 'AC & CCTV'],
        ],
        [
            'name' => 'Lab 402',
            'img' => 'https://picsum.photos/seed/ruang-meeting/800/500.jpg',
            'items' => ['Rack Server', 'Proyektor Interaktif', 'AC'],
        ],
        [
            'name' => 'Lab 403',
            'img' => 'https://picsum.photos/seed/ruang-server/800/500.jpg',
            'items' => ['Proyektor Interaktif', 'AC'],
        ],
    ],

    'faqs' => [
        [
            'q' => 'Apa itu CORSIL?',
            'a' => 'CORSIL (Center of Information Systems Laboratory) adalah laboratorium di bawah Program Studi Sistem Informasi yang berfungsi sebagai pusat riset, pengembangan, dan praktikum mahasiswa di bidang sistem informasi.',
        ],
        [
            'q' => 'Bagaimana cara mengakses layanan web CORSIL?',
            'a' => 'Seluruh layanan web yang dikelola CORSIL dapat diakses melalui halaman "Ekosistem Web" pada bagian List Web di atas. Klik kartu yang sesuai untuk diarahkan ke layanan yang Anda butuhkan.',
        ],
        [
            'q' => 'Siapa saja yang bisa menggunakan fasilitas lab?',
            'a' => 'Fasilitas laboratorium utamanya diperuntukkan bagi mahasiswa Prodi Sistem Informasi yang sedang menjalani praktikum, riset, atau proyek. Dosen dan peneliti terkait juga dapat memanfaatkan ruang meeting dan co-working space.',
        ],
        [
            'q' => 'Bagaimana cara bergabung menjadi asisten laboratorium?',
            'a' => 'Rekrutmen asisten lab dilakukan setiap awal semester melalui seleksi tertulis, praktik, dan wawancara. Informasi lengkap diumumkan melalui kanal resmi CORSIL dan papan pengumuman lab.',
        ],
        [
            'q' => 'Apakah lab menerima kerjasama dengan pihak eksternal?',
            'a' => 'Ya, CORSIL terbuka untuk kerjasama riset, pengembangan sistem, magang mahasiswa, dan program pengabdian masyarakat dengan industri, pemerintah, maupun institusi akademik lainnya.',
        ],
        [
            'q' => 'Jam operasional laboratorium?',
            'a' => 'Lab Komputer Utama beroperasi Senin-Jumat pukul 08.00-17.00 WIB. Co-working space tersedia hingga pukul 21.00 WIB untuk kegiatan riset dan pengembangan. Ruang server beroperasi 24/7.',
        ],
    ],

    'navLinks' => [
        ['label' => 'Tentang', 'href' => '#about'],
        ['label' => 'Ekosistem', 'href' => '#weblist'],
        ['label' => 'Tim', 'href' => '#team'],
        ['label' => 'Fasilitas', 'href' => '#facilities'],
        ['label' => 'Seleksi Asisten', 'href' => 'https://corsil.labsi.web.id/seleksi'],
        ['label' => 'FAQ', 'href' => '#faq'],
    ],

    'marqueeWords' => [
        'RESEARCH',
        'DEVELOPMENT',
        'INNOVATION',
        'COLLABORATION',
        'SYSTEMS',
        'INFORMATION',
        'TECHNOLOGY',
        'PRACTICUM',
        'DATA',
        'NETWORK',
    ],

];
