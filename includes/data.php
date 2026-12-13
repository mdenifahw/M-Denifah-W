<?php
declare(strict_types=1);

const NAV_ITEMS = [
    ['id' => 'home',       'label' => 'Home',       'href' => '#home'],
    ['id' => 'portofolio', 'label' => 'Portofolio', 'href' => '#portofolio'],
    ['id' => 'skills',     'label' => 'Skills',     'href' => '#skills'],
    ['id' => 'experience', 'label' => 'Experience', 'href' => '#experience'],
    ['id' => 'contact',    'label' => 'Contact',    'href' => '#contact'],
];

const HOME_TECHNOLOGIES = [
    ['name' => 'Laravel',            'image' => 'images/4.1 Laravel.jpg',            'tag' => 'Backend Framework'],
    ['name' => 'Claude AI',          'image' => 'images/4.2 Claude AI.jpg',          'tag' => 'AI Assistant'],
    ['name' => 'Flutter',            'image' => 'images/4.3 Flutter.jpg',            'tag' => 'Cross-Platform'],
    ['name' => 'Git',                'image' => 'images/4.4 Git.jpg',                'tag' => 'Version Control'],
    ['name' => 'Google Antigravity', 'image' => 'images/4.5 Google Antigravity.jpg', 'tag' => 'Development IDE'],
];

// Informasi singkat di bawah foto kedua pada bagian Portofolio (mengisi ruang kosong desktop secara natural)
const PORTFOLIO_PROFILE_NOTES = [
    ['label' => 'Pendidikan',    'value' => 'S1 Sistem Komputer — Universitas Raharja (Semester 7)'],
    ['label' => 'Kesibukan',     'value' => 'Bekerja di PT Gajah Tunggal Tbk sambil aktif mengembangkan project'],
    ['label' => 'Fokus Teknis',  'value' => 'Web PHP Native, Android Java, IoT ESP32 & Desain Teknis'],
    ['label' => 'Domisili',      'value' => 'Kota Tangerang, Banten'],
];

/*
 * PANDUAN PENGISIAN PROJECT & FOTO:
 * ---------------------------------------------------------------------------
 * kind:
 *   - 'website'  : Project murni website -> tombol di tabel langsung membuka link 'website'.
 *   - 'mixed'    : Project campuran (Web + Mobile) -> tombol di tabel membuka halaman detail project,
 *                  dan di dalamnya tersedia tombol link menuju website + galeri foto slider kiri/kanan.
 *   - 'mobile'   : Project aplikasi mobile -> tombol di tabel membuka halaman detail project
 *                  (dilengkapi tombol unduh file & galeri foto slider kiri/kanan).
 *   - 'hardware' : Project IoT / Mikrokontroler -> tombol di tabel membuka halaman detail project
 *                  (dilengkapi kotak foto di kanan + tombol menuju video YouTube).
 *   - 'design'   : Project Desain -> tombol di tabel membuka halaman galeri hasil desain.
 *
 * Cara menambah foto project:
 *   Simpan foto di folder images/ lalu tambahkan ke array 'gallery':
 *   ['src' => 'images/nama-foto-1.png', 'caption' => 'Tampilan Halaman Login'],
 *   ['src' => 'images/nama-foto-2.png', 'caption' => 'Tampilan Dashboard'],
 *
 *   Jika jumlah foto di 'gallery' kurang dari 'gallerySlots', sisa slot otomatis tampil
 *   sebagai kotak kosong (placeholder) yang rapi dan bisa digeser dengan tombol kiri & kanan.
 */
const PORTFOLIO_CATEGORIES = [
    'software' => [
        'title'    => 'Software Project',
        'subtitle' => 'Website App & Mobile App',
        'projects' => [
            [
                'slug'         => 'this-web',
                'name'         => 'This Web',
                'kind'         => 'website',
                'type'         => 'Website',
                'tools'        => 'PHP Native',
                'function'     => 'Website Portfolio Pribadi untuk menampilkan project dan pengalaman saya',
                'website'      => '#home',
                'summary'      => 'Website pribadi yang saya bangun menggunakan PHP Native tanpa framework berat untuk merangkum riwayat kuliah, project yang pernah dikerjakan, serta pengalaman kerja dan organisasi.',
                'highlights'   => [
                    'Navigasi satu halaman (Home, Portofolio, Skills, Experience, Contact)',
                    'Layout responsif untuk layar desktop, tablet, hingga ponsel',
                    'Formulir pesan langsung dengan validasi dan keamanan server-side',
                ],
                'gallery'      => [],
                'gallerySlots' => 1,
                'download'     => null,
            ],
            [
                'slug'         => 'gtbs',
                'name'         => 'GTBS',
                'kind'         => 'mixed',
                'type'         => 'Web App & Mobile App',
                'tools'        => 'PHP Native & Java',
                'function'     => 'Sistem untuk melacak setiap hasil produksi dan aktivitas karyawan di sebuah pabrik',
                'website'      => 'https://gtbarcodesystem.vercel.app/',
                'summary'      => 'GTBS (GT Barcode System) merupakan project gabungan aplikasi web dan mobile Android untuk mencatat output produksi harian serta aktivitas kerja operator di pabrik agar pelaporan lebih cepat dan rapi.',
                'highlights'   => [
                    'Pencatatan hasil produksi per shift dan per bagian kerja',
                    'Integrasi data antara aplikasi Android (Java) dan dashboard web (PHP Native)',
                    'Rekap laporan operasional harian yang mudah ditelusuri kembali',
                ],
                'gallery'      => [
                    ['src' => 'images/2.2 GTBS.png', 'caption' => 'Halaman Utama GTBS'],
                ],
                'gallerySlots' => 3,
                'download'     => null,
            ],
            [
                'slug'         => 'my-money',
                'name'         => 'My Money',
                'kind'         => 'mobile',
                'type'         => 'Mobile App',
                'tools'        => 'Java',
                'function'     => 'Aplikasi manajemen keuangan pribadi',
                'website'      => '',
                'summary'      => 'My Money adalah aplikasi Android berbasis Java yang saya buat untuk mencatat pemasukan dan pengeluaran sehari-hari supaya arus uang pribadi lebih terkontrol.',
                'highlights'   => [
                    'Input pemasukan dan pengeluaran harian berdasarkan kategori',
                    'Perhitungan sisa saldo otomatis dari riwayat transaksi',
                    'Tampilan ringan dan sederhana untuk pemakaian cepat di ponsel',
                ],
                'gallery'      => [
                    ['src' => 'images/2.1 My Money (full).png', 'caption' => 'Tampilan Aplikasi My Money'],
                ],
                'gallerySlots' => 3,
                'download'     => [
                    'label' => 'Download File My Money',
                    'file'  => 'downloads/MyMoney-Release-Notes.txt',
                    'note'  => 'File unduhan berada di folder downloads/ (siap diganti dengan file .apk versi terbaru).',
                ],
            ],
            [
                'slug'         => 'defostore',
                'name'         => 'Defostore',
                'kind'         => 'website',
                'type'         => 'Web App',
                'tools'        => 'PHP Native',
                'function'     => 'Aplikasi manajemen keuangan pribadi',
                'website'      => 'https://defostore.vercel.app/index.html',
                'summary'      => 'Defostore adalah aplikasi berbasis web untuk membantu pencatatan transaksi dan pengelolaan keuangan pribadi langsung melalui browser.',
                'highlights'   => [
                    'Pencatatan transaksi masuk dan keluar secara terstruktur',
                    'Ringkasan saldo yang terhitung otomatis',
                    'Dapat diakses dari browser desktop maupun ponsel',
                ],
                'gallery'      => [],
                'gallerySlots' => 3,
                'download'     => null,
            ],
        ],
    ],
    'hardware' => [
        'title'    => 'Hardware Project',
        'subtitle' => 'Mikrokontroler, IoT & Embedded System',
        'projects' => [
            [
                'slug'         => 'smart-farming',
                'name'         => 'Smart Farming',
                'kind'         => 'hardware',
                'type'         => 'IoT',
                'tools'        => 'ESP32',
                'function'     => 'Untuk memanajemen sebuah pertanian sederhana dengan bantuan Mikrokontroler',
                'youtube'      => 'https://www.youtube.com/', // Ganti dengan link video YouTube Smart Farming kamu
                'summary'      => 'Rangkaian otomasi pertanian sederhana berbasis mikrokontroler ESP32 yang membaca kelembapan tanah serta kondisi lingkungan, lalu mengatur penyiraman tanaman secara otomatis.',
                'highlights'   => [
                    'Pembacaan sensor kelembapan tanah dan suhu secara berkala',
                    'Kontrol pompa air otomatis saat media tanam mulai kering',
                    'Terhubung ke Wi-Fi ESP32 untuk pemantauan data jarak jauh',
                ],
                'gallery'      => [],
                'gallerySlots' => 3,
                'download'     => null,
            ],
            [
                'slug'         => 'absensi',
                'name'         => 'Absensi',
                'kind'         => 'hardware',
                'type'         => 'IoT',
                'tools'        => 'ESP32-CAM',
                'function'     => 'Melakukan absensi melalui penangkapan gambar QR dengan ESP32-CAM',
                'youtube'      => 'https://www.youtube.com/', // Ganti dengan link video YouTube Absensi ESP32-CAM kamu
                'summary'      => 'Alat absensi mandiri menggunakan modul kamera ESP32-CAM untuk memindai QR Code dan langsung mengirimkan data kehadiran ke sistem pencatatan melalui jaringan Wi-Fi.',
                'highlights'   => [
                    'Pembacaan QR Code langsung dari kamera ESP32-CAM',
                    'Pengiriman log waktu kehadiran otomatis lewat jaringan Wi-Fi',
                    'Perangkat ringkas dan hemat biaya untuk kebutuhan kelas atau organisasi',
                ],
                'gallery'      => [],
                'gallerySlots' => 3,
                'download'     => null,
            ],
        ],
    ],
    'design' => [
        'title'    => 'Design Project',
        'subtitle' => 'Design Grafis (Figma, AutoCAD, KiCAD)',
        'projects' => [
            [
                'slug'         => 'figma-design',
                'name'         => 'Figma',
                'kind'         => 'design',
                'type'         => 'UI/UX Design',
                'tools'        => 'Figma',
                'function'     => 'Perancangan wireframe, prototype, dan tampilan antarmuka aplikasi web maupun mobile',
                'summary'      => 'Dokumentasi rancangan antarmuka aplikasi dan website yang saya kerjakan di Figma sebelum diimplementasikan ke dalam kode.',
                'highlights'   => [],
                'gallery'      => [],
                'gallerySlots' => 3,
                'download'     => null,
            ],
            [
                'slug'         => 'autocad-design',
                'name'         => 'AutoCAD',
                'kind'         => 'design',
                'type'         => 'Technical CAD',
                'tools'        => 'AutoCAD',
                'function'     => 'Pembuatan gambar kerja dan desain teknis 2D/3D dengan ukuran presisi',
                'summary'      => 'Kumpulan gambar teknik dan rancangan komponen yang saya buat menggunakan AutoCAD.',
                'highlights'   => [],
                'gallery'      => [],
                'gallerySlots' => 3,
                'download'     => null,
            ],
        ],
    ],
];

const SKILLS_CATEGORIES = [
    [
        'id'       => 'software-skills',
        'title'    => 'Software Skills',
        'subtitle' => 'Tools & bahasa pemrograman yang sehari-hari saya gunakan untuk membangun aplikasi',
        'items'    => [
            ['name' => 'Claude AI',       'category' => 'AI Assistant',     'focus' => 'Diskusi logika kode, debugging, dan eksplorasi solusi teknis'],
            ['name' => 'Antigravity IDE', 'category' => 'Code Editor / IDE','focus' => 'Lingkungan kerja utama dalam menulis dan merapikan proyek web & aplikasi'],
            ['name' => 'Android Studio',  'category' => 'Mobile Dev',       'focus' => 'Membangun aplikasi Android native menggunakan bahasa Java'],
            ['name' => 'Arduino IDE',     'category' => 'Embedded IDE',     'focus' => 'Menulis dan mengunggah program C/C++ ke papan ESP32 & Arduino'],
            ['name' => 'MS Office',       'category' => 'Administrasi',     'focus' => 'Menyusun laporan teknis, rekapitulasi spreadsheet, dan materi presentasi'],
            ['name' => 'HTML',            'category' => 'Web Frontend',     'focus' => 'Menyusun struktur halaman web yang rapi dan semantik'],
            ['name' => 'CSS',             'category' => 'Web Frontend',     'focus' => 'Mengatur tata letak responsif untuk tampilan desktop maupun mobile'],
            ['name' => 'PHP',             'category' => 'Web Backend',      'focus' => 'Pemrograman backend PHP Native, pemrosesan data, dan koneksi API'],
        ],
    ],
    [
        'id'       => 'hardware-skills',
        'title'    => 'Hardware Skills',
        'subtitle' => 'Perangkat mikrokontroler dan sistem tertanam untuk proyek IoT',
        'items'    => [
            ['name' => 'ESP32',   'category' => 'Mikrokontroler IoT', 'focus' => 'Koneksi Wi-Fi, pemanfaatan modul ESP32-CAM, pembacaan sensor & kontrol relay'],
            ['name' => 'Arduino', 'category' => 'Embedded System',    'focus' => 'Perakitan rangkaian dasar, uji coba sensor analog/digital, dan aktuator'],
        ],
    ],
    [
        'id'       => 'network-skills',
        'title'    => 'Network Engineer',
        'subtitle' => 'Simulasi jaringan komputer, pemantauan paket data, dan sistem operasi Linux',
        'items'    => [
            ['name' => 'Wireshark',           'category' => 'Network Analysis',   'focus' => 'Memantau lalu lintas paket data dan mengecek protokol jaringan'],
            ['name' => 'Cisco Packet Tracer', 'category' => 'Network Simulation', 'focus' => 'Merancang simulasi topologi LAN, pengalamatan IP, routing, dan VLAN'],
            ['name' => 'Ubuntu',              'category' => 'Linux OS',           'focus' => 'Pengoperasian terminal Linux dasar, manajemen file, dan konfigurasi jaringan'],
        ],
    ],
];

const WORK_EXPERIENCES = [
    [
        'entityType' => 'Perusahaan',
        'entity'     => 'PT Gajah Tunggal Tbk',
        'period'     => 'Maret 2024 - Sekarang',
        'role'       => 'Worker',
        'active'     => true,
    ],
    [
        'entityType' => 'Perusahaan',
        'entity'     => 'PT Secure Parking Indonesia',
        'period'     => 'Januari - Februari 2024',
        'role'       => 'Parking Attendant',
        'active'     => false,
    ],
    [
        'entityType' => 'Organisasi',
        'entity'     => 'OSIS SMAN 15 Kota Tangerang',
        'period'     => '2022 - 2023',
        'role'       => 'Ketua Umum OSIS',
        'active'     => false,
    ],
    [
        'entityType' => 'Organisasi',
        'entity'     => 'OSIS SMAN 15 Kota Tangerang',
        'period'     => '2021 - 2022',
        'role'       => 'Seksi Bidang 7',
        'active'     => false,
    ],
];

const EVENT_EXPERIENCES = [
    ['no' => 1,  'role' => 'MARSHAL',                 'event' => 'ISOPLUS RUN JAKARTA SERIES 2025',               'period' => '5 Oktober 2025'],
    ['no' => 2,  'role' => 'REFRESHMENT',             'event' => 'JRF Wondr Jakarta Running Fest 2024',           'period' => '13 Oktober 2024'],
    ['no' => 3,  'role' => 'MARSHAL',                 'event' => 'LPS MONAS HALF MARATHON, RECONNECT FOR CHANGE', 'period' => '30 Juni 2024'],
    ['no' => 4,  'role' => 'HUMAN DIRECTIONAL SIGNS', 'event' => 'HUT PT ABIP RAYA 44TH',                         'period' => '16 November 2024'],
    ['no' => 5,  'role' => 'Marshall',                'event' => 'Isoplus Run 2025',                              'period' => '5 Oktober 2025'],
    ['no' => 6,  'role' => 'Marshall',                'event' => 'Garmin Run 2024',                               'period' => '29 September 2024'],
    ['no' => 7,  'role' => 'Logistik',                'event' => 'Digiland Run 2025',                             'period' => '18 Mei 2025'],
    ['no' => 8,  'role' => 'Marshall',                'event' => 'Wondr Jakarta Running Fest 2025',               'period' => '26 Oktober 2025'],
    ['no' => 9,  'role' => 'Marshall',                'event' => 'Bank Saqu Sunrise Society Vol.3 Takover GBK',   'period' => '01 November 2025'],
    ['no' => 10, 'role' => 'Refreshment',             'event' => 'Planet Sports Run (Unlock your best together)', 'period' => '15 Februari 2026'],
    ['no' => 11, 'role' => 'Marshall',                'event' => 'Yellow Run 2026',                               'period' => '7 Juni 2026'],
    ['no' => 12, 'role' => 'Marshall',                'event' => 'Merdeka Run 2026',                              'period' => '30 Agustus 2026'],
    ['no' => 13, 'role' => 'Cut Off Point',           'event' => 'UI Half Marathon',                              'period' => '11 Oktober 2026'],
];

/**
 * Cari satu project berdasarkan slug.
 *
 * @return array<string, mixed>|null
 */
function find_project_by_slug(string $slug): ?array
{
    foreach (PORTFOLIO_CATEGORIES as $catKey => $category) {
        foreach ($category['projects'] as $project) {
            if ($project['slug'] === $slug) {
                $project['categoryKey'] = $catKey;
                $project['categoryTitle'] = $category['title'];
                $project['categorySubtitle'] = $category['subtitle'];
                return $project;
            }
        }
    }
    return null;
}

/**
 * Menentukan link tombol pada tabel Portofolio:
 * - Jika project murni website ('kind' === 'website'), tombol langsung membuka URL website-nya.
 * - Jika bukan murni website (mobile, campuran web+mobile, hardware, design), tombol membuka halaman detail project.
 *
 * @param array<string, mixed> $project
 * @return array{href: string, label: string, external: bool}
 */
function resolve_portfolio_action(array $project): array
{
    $kind = (string) ($project['kind'] ?? '');
    $website = trim((string) ($project['website'] ?? ''));

    if ($kind === 'website' && $website !== '') {
        $isExternal = (bool) preg_match('#^https?://#i', $website);
        return [
            'href'     => $website,
            'label'    => $isExternal ? 'Buka Website' : 'Halaman Ini',
            'external' => $isExternal,
        ];
    }

    $label = $kind === 'design' ? 'Lihat Desain' : 'Lihat Project';
    return [
        'href'     => 'project.php?slug=' . rawurlencode((string) $project['slug']),
        'label'    => $label,
        'external' => false,
    ];
}
