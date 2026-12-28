<?php

declare(strict_types=1);

const NAV_ITEMS = [
    ['id' => 'home',       'label' => 'Home',       'href' => '#home'],
    ['id' => 'portofolio', 'label' => 'Portofolio', 'href' => '#portofolio'],
    ['id' => 'skills',     'label' => 'Skills',     'href' => '#skills'],
    ['id' => 'experience', 'label' => 'Experience', 'href' => '#experience'],
    ['id' => 'contact',    'label' => 'Contact',    'href' => '#contact'],
];

// Seluruh logo pada Home diambil melalui tautan ikon eksternal (sama seperti bagian Skills) agar ukuran project ringan
const HOME_TECHNOLOGIES = [
    [
        'name'  => 'Laravel',
        'image' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/laravel/laravel-original.svg',
        'tag'   => 'Backend Framework',
    ],
    [
        'name'  => 'Claude AI',
        'image' => 'https://cdn.jsdelivr.net/gh/homarr-labs/dashboard-icons/svg/claude-ai.svg',
        'tag'   => 'AI Assistant',
    ],
    [
        'name'  => 'Flutter',
        'image' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/flutter/flutter-original.svg',
        'tag'   => 'Cross-Platform',
    ],
    [
        'name'  => 'Git',
        'image' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/git/git-original.svg',
        'tag'   => 'Version Control',
    ],
    [
        'name'  => 'Google Antigravity',
        'image' => 'https://antigravity.google/assets/image/antigravity-logo.png',
        'tag'   => 'Development IDE',
    ],
];

const PORTFOLIO_PROFILE_NOTES = [
    ['label' => 'Pendidikan',   'value' => 'S1 Sistem Komputer — Universitas Raharja (Semester 7)'],
    ['label' => 'Kesibukan',    'value' => 'Bekerja di PT Gajah Tunggal Tbk sambil aktif membangun project'],
    ['label' => 'Domisili',     'value' => 'Kota Tangerang, Banten'],
];

/*
 * 4 DIVISI / KATEGORI PORTOFOLIO
 * ---------------------------------------------------------------------------
 * Masing-masing kategori tampil sebagai kartu gambar bergaya tombol di #portofolio
 * dan mengarah ke halaman category.php?cat=<key> yang dilengkapi GIF interaktif
 * di bagian atas serta tabel daftar project di bawahnya.
 */
const PORTFOLIO_CATEGORIES = [
    'software-engineer' => [
        'title'       => 'Software Engineer',
        'caption'     => 'SOFTWARE ENGINEER',
        'subtitle'    => 'Website App, Mobile App & UI/UX Prototyping',
        'description' => 'Pengembangan aplikasi berbasis web PHP Native, aplikasi mobile Android (Java & Kotlin), serta perancangan antarmuka sistem.',
        'cover'       => 'images/BG Software Engineer.png',
        'gif'         => 'https://media.giphy.com/media/qgQUggAC3Pfv687qPC/giphy.gif',
        'projects'    => [
            [
                'slug'         => 'this-web',
                'name'         => 'This Web',
                'kind'         => 'website',
                'type'         => 'Website',
                'tools'        => 'PHP Native',
                'function'     => 'Website Portfolio Pribadi untuk menampilkan project dan pengalaman saya',
                'website'      => 'index.php#home',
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
                'slug'         => 'my-nobo',
                'name'         => 'My Nobo',
                'kind'         => 'mobile',
                'type'         => 'Mobile App',
                'tools'        => 'Kotlin',
                'function'     => 'Aplikasi membaca & mencatat.',
                'website'      => '',
                'summary'      => 'My Nobo adalah aplikasi Android berbasis Kotlin yang saya buat untuk memudahkan aktivitas membaca materi sekaligus menyimpan catatan penting secara rapi di ponsel.',
                'highlights'   => [
                    'Ruang baca yang bersih dan nyaman untuk penggunaan harian',
                    'Penyimpanan dan pengelolaan catatan pribadi secara praktis',
                    'Dibangun native dengan bahasa Kotlin agar ringan dijalankan',
                ],
                'gallery'      => [
                    ['src' => 'images/2.4 My Nobo.png', 'caption' => 'Tampilan Aplikasi My Nobo'],
                ],
                'gallerySlots' => 4,
                'download'     => [
                    'label' => 'Download File My Nobo',
                    'file'  => 'downloads/MyNobo-Release-Notes.txt',
                    'note'  => 'File unduhan berada di folder downloads/ (siap diganti dengan file .apk versi terbaru).',
                ],
            ],
            [
                'slug'         => 'my-icam',
                'name'         => 'My iCam',
                'kind'         => 'mobile',
                'type'         => 'Mobile App',
                'tools'        => 'Kotlin & Python',
                'function'     => 'Aplikasi kamera yang memberikan kualitas gambar seperti menggunakan iPhone Series.',
                'website'      => '',
                'summary'      => 'My iCam adalah aplikasi kamera Android berbasis Kotlin & Python yang dirancang untuk mengolah warna, pencahayaan, dan ketajaman foto agar mendekati karakter hasil kamera iPhone Series.',
                'highlights'   => [
                    'Pemrosesan tone warna dan kontras otomatis ala iPhone Series',
                    'Antarmuka pemotretan simpel dan responsif berbasis Kotlin',
                    'Dukungan olah citra teroptimasi menggunakan modul Python',
                ],
                'gallery'      => [
                    ['src' => 'images/2.3 My iCam.png', 'caption' => 'Tampilan Aplikasi My iCam'],
                ],
                'gallerySlots' => 4,
                'download'     => [
                    'label' => 'Download File My iCam',
                    'file'  => 'downloads/MyiCam-Release-Notes.txt',
                    'note'  => 'File unduhan berada di folder downloads/ (siap diganti dengan file .apk versi terbaru).',
                ],
            ],
            [
                'slug'         => 'defostore',
                'name'         => 'Defostore',
                'kind'         => 'website',
                'type'         => 'Web App',
                'tools'        => 'PHP Native',
                'function'     => 'Aplikasi berbasis web untuk menampilkan produk affiliate.',
                'website'      => 'https://defostore.vercel.app/index.html',
                'summary'      => 'Defostore adalah aplikasi berbasis web untuk menampilkan produk affiliate.',
                'highlights'   => [
                    'Tampilannya sederhana dan mudah digunakan',
                ],
                'gallery'      => [],
                'gallerySlots' => 3,
                'download'     => null,
            ],
            [
                'slug'         => 'my-koran',
                'name'         => 'My Koran',
                'kind'         => 'website',
                'type'         => 'Web App',
                'tools'        => 'PHP Native',
                'function'     => 'Aplikasi berbasis web latihan tes pauli ataupun kraepelin.',
                'website'      => 'https://my-koran-eosin.vercel.app/',
                'summary'      => 'My Koran adalah aplikasi berbasis web untuk latihan tes pauli ataupun kraepelin.',
                'highlights'   => [
                    'Tampilannya sederhana dan mudah digunakan',
                ],
                'gallery'      => [],
                'gallerySlots' => 3,
                'download'     => null,
            ],
        ],
    ],

    'embedded-iot' => [
        'title'       => 'Embedded System & IoT',
        'caption'     => 'EMBEDDED SYSTEM & IOT',
        'subtitle'    => 'Mikrokontroler, Sensor, Otomasi & Desain CAD',
        'description' => 'Perancangan perangkat berbasis ESP32, ESP32-CAM, Arduino, beserta desain komponen teknis pendukungnya.',
        'cover'       => 'images/BG Embedded System & IoT.png',
        'gif'         => 'https://media.giphy.com/media/l0HlNaQ6gWfllcjDO/giphy.gif',
        'projects'    => [
            [
                'slug'         => 'smart-farming',
                'name'         => 'Smart Farming',
                'kind'         => 'hardware',
                'type'         => 'IoT',
                'tools'        => 'ESP32',
                'function'     => 'Untuk memanajemen sebuah pertanian sederhana dengan bantuan Mikrokontroler',
                'youtube'      => 'https://www.youtube.com/',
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
                'youtube'      => 'https://www.youtube.com/',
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
            [
                'slug'         => 'autocad-design',
                'name'         => 'AutoCAD Technical Design',
                'kind'         => 'design',
                'type'         => 'Technical CAD',
                'tools'        => 'AutoCAD & KiCAD',
                'function'     => 'Pembuatan gambar kerja, skematik, dan desain enclosure perangkat keras 2D/3D',
                'summary'      => 'Kumpulan gambar teknik dan rancangan komponen perangkat keras yang saya buat menggunakan AutoCAD dan KiCAD.',
                'highlights'   => [],
                'gallery'      => [],
                'gallerySlots' => 3,
                'download'     => null,
            ],
        ],
    ],

    'networking' => [
        'title'       => 'Networking',
        'caption'     => 'NETWORKING',
        'subtitle'    => 'Topologi Jaringan, Analisis Paket & Konfigurasi Router',
        'description' => 'Simulasi arsitektur jaringan komputer, manajemen perangkat MikroTik via Winbox, serta analisis lalu lintas paket data.',
        'cover'       => 'images/BG Networking.jpg',
        'gif'         => 'https://media.giphy.com/media/26tn33aiTi1jkl6H6/giphy.gif',
        'projects'    => [
            [
                'slug'         => 'enterprise-vlan-topology',
                'name'         => 'Simulasi Topologi LAN & VLAN',
                'kind'         => 'mobile',
                'type'         => 'Network Simulation',
                'tools'        => 'Cisco Packet Tracer',
                'function'     => 'Perancangan segmentasi jaringan multi-divisi menggunakan VLAN, routing antar-subnet, dan DHCP server',
                'website'      => '',
                'summary'      => 'Perancangan dan pengujian simulasi topologi jaringan skala gedung di Cisco Packet Tracer untuk memisahkan lalu lintas antar-departemen menggunakan VLAN dan routing terpusat.',
                'highlights'   => [
                    'Pembagian subnet IP dan konfigurasi VLAN pada switch manageable',
                    'Inter-VLAN routing serta pengaturan DHCP otomatis per segmen',
                    'Pengujian konektivitas dan keamanan akses antar-jaringan',
                ],
                'gallery'      => [],
                'gallerySlots' => 3,
                'download'     => null,
            ],
            [
                'slug'         => 'packet-analysis-mikrotik',
                'name'         => 'Manajemen Router & Analisis Paket',
                'kind'         => 'mobile',
                'type'         => 'Network Administration',
                'tools'        => 'Winbox, Wireshark & Ubuntu',
                'function'     => 'Konfigurasi dasar router MikroTik serta pemantauan trafik jaringan untuk troubleshooting',
                'website'      => '',
                'summary'      => 'Eksplorasi manajemen bandwidth, firewall NAT pada MikroTik melalui Winbox serta inspeksi paket protokol jaringan menggunakan Wireshark di lingkungan Linux Ubuntu.',
                'highlights'   => [
                    'Konfigurasi IP, NAT, DHCP, dan manajemen bandwidth dasar via Winbox',
                    'Capture dan filter paket TCP/UDP/HTTP menggunakan Wireshark',
                    'Pengujian layanan jaringan menggunakan utilitas CLI pada Ubuntu',
                ],
                'gallery'      => [],
                'gallerySlots' => 3,
                'download'     => null,
            ],
        ],
    ],

    'artificial-intelligence' => [
        'title'       => 'Artificial Intelligence',
        'caption'     => 'ARTIFICIAL INTELLIGENCE',
        'subtitle'    => 'AI-Assisted Engineering, Prompt Workflow & Agentic Automation',
        'description' => 'Pemanfaatan model AI modern dan agentic workflow untuk mempercepat riset, penulisan kode, dan otomasi tugas teknis.',
        'cover'       => 'images/BG Artificial Intelligence.png',
        'gif'         => 'https://media.giphy.com/media/v1.Y2lkPTc5MGI3NjExbW5lenZyZHI5OXM2eW95b3pmMG40cWVrMDhtNjVuM3A4dGNxa2g2dSZlcD12MV9pbnRlcm5hbF9naWZfYnlfaWQmY3Q9Zw/L1R1tvI9svkIWwpVYr/giphy.gif',
        'projects'    => [
            [
                'slug'         => 'agentic-dev-workflow',
                'name'         => 'Agentic Web & App Workflow',
                'kind'         => 'mobile',
                'type'         => 'AI Engineering',
                'tools'        => 'Claude AI & Antigravity',
                'function'     => 'Penerapan kolaborasi AI agent untuk perancangan arsitektur, pembuatan fitur, dan debugging aplikasi secara terukur',
                'website'      => '',
                'summary'      => 'Eksperimen pengembangan perangkat lunak terstruktur dengan menggabungkan Antigravity IDE dan Claude AI untuk membangun website dan aplikasi yang rapi, responsif, dan teruji.',
                'highlights'   => [
                    'Perancangan spesifikasi teknis dan struktur prompt yang terarah',
                    'Iterasi UI/UX dan validasi kode backend secara cepat',
                    'Audit keamanan form, responsivitas layar, dan optimasi performa',
                ],
                'gallery'      => [],
                'gallerySlots' => 3,
                'download'     => null,
            ],
            [
                'slug'         => 'multi-model-automation',
                'name'         => 'Eksplorasi Otomasi Multi-Model AI',
                'kind'         => 'mobile',
                'type'         => 'AI Automation',
                'tools'        => 'OpenClaw, Gemini AI & DeepSeek',
                'function'     => 'Pemanfaatan asisten AI otonom dan berbagai LLM untuk otomasi alur kerja harian dan riset materi kuliah',
                'website'      => '',
                'summary'      => 'Pemanfaatan OpenClaw bersama model bahasa seperti Gemini AI, ChatGPT, dan DeepSeek untuk merangkum dokumentasi teknis, mengotomasi skrip, serta membandingkan solusi algoritma.',
                'highlights'   => [
                    'Integrasi asisten OpenClaw untuk membantu otomasi tugas berulang',
                    'Perbandingan hasil penalaran kode menggunakan DeepSeek, Gemini, dan ChatGPT',
                    'Penyusunan dokumentasi teknis dan pemecahan bug lintas bahasa pemrograman',
                ],
                'gallery'      => [],
                'gallerySlots' => 3,
                'download'     => null,
            ],
        ],
    ],
];

/*
 * 4 KATEGORI SKILLS (Tampil dalam bentuk grid ikon/logo interaktif tanpa teks statis)
 * Seluruh URL ikon telah diverifikasi aktif (HTTP 200).
 */
const SKILLS_CATEGORIES = [
    [
        'id'    => 'bahasa-komputer',
        'title' => 'Bahasa Komputer',
        'items' => [
            ['name' => 'HTML',        'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/html5/html5-original.svg'],
            ['name' => 'CSS',         'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/css3/css3-original.svg'],
            ['name' => 'JavaScript',  'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/javascript/javascript-original.svg'],
            ['name' => 'PHP',         'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/php/php-original.svg'],
            ['name' => 'Java',        'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/java/java-original.svg'],
            ['name' => 'Python',      'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/python/python-original.svg'],
            ['name' => 'Kotlin',      'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/kotlin/kotlin-original.svg'],
            ['name' => 'TypeScript',  'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/typescript/typescript-original.svg'],
            ['name' => 'C++',         'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/cplusplus/cplusplus-original.svg'],
        ],
    ],
    [
        'id'    => 'framework',
        'title' => 'Framework',
        'items' => [
            ['name' => 'Laravel',  'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/laravel/laravel-original.svg'],
            ['name' => 'Node.JS',  'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/nodejs/nodejs-original.svg'],
            ['name' => 'React',    'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/react/react-original.svg'],
            ['name' => 'Next JS',  'icon' => 'https://cdn.simpleicons.org/nextdotjs/FFFFFF'],
        ],
    ],
    [
        'id'    => 'software',
        'title' => 'Software',
        'items' => [
            ['name' => 'MS Office',           'icon' => 'https://cdn.jsdelivr.net/gh/homarr-labs/dashboard-icons/svg/microsoft-office.svg'],
            ['name' => 'Antigravity',         'icon' => 'https://antigravity.google/assets/image/antigravity-logo.png'],
            ['name' => 'Cisco Packet Tracer', 'icon' => 'https://cdn.simpleicons.org/cisco/38BDF8'],
            ['name' => 'Wireshark',           'icon' => 'https://cdn.simpleicons.org/wireshark/38BDF8'],
            ['name' => 'Android Studio',      'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/androidstudio/androidstudio-original.svg'],
            ['name' => 'Arduino IDE',         'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/arduino/arduino-original.svg'],
            ['name' => 'AutoCAD',             'icon' => 'https://cdn.simpleicons.org/autocad/F43F5E'],
            ['name' => 'KiCAD',               'icon' => 'https://cdn.simpleicons.org/kicad/60A5FA'],
            ['name' => 'Ubuntu',              'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/ubuntu/ubuntu-original.svg'],
            ['name' => 'Winbox',              'icon' => 'https://cdn.simpleicons.org/mikrotik/38BDF8'],
            ['name' => 'Windows',             'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/windows11/windows11-original.svg'],
        ],
    ],
    [
        'id'    => 'artificial-intelligence',
        'title' => 'Artificial Intelligence',
        'items' => [
            ['name' => 'Claude AI', 'icon' => 'https://cdn.jsdelivr.net/gh/homarr-labs/dashboard-icons/svg/claude-ai.svg'],
            ['name' => 'Chat GPT',  'icon' => 'https://api.iconify.design/simple-icons/openai.svg?color=%2310a37f'],
            ['name' => 'Gemini AI', 'icon' => 'https://cdn.jsdelivr.net/gh/homarr-labs/dashboard-icons/svg/google-gemini.svg'],
            ['name' => 'Deepseek',  'icon' => 'https://cdn.jsdelivr.net/gh/homarr-labs/dashboard-icons/svg/deepseek.svg'],
            ['name' => 'Openclaw',  'icon' => 'https://cdn.jsdelivr.net/gh/homarr-labs/dashboard-icons/svg/openclaw.svg'],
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
 * Cari kategori portofolio berdasarkan slug key.
 *
 * @return array<string, mixed>|null
 */
function find_category_by_key(string $key): ?array
{
    if (!isset(PORTFOLIO_CATEGORIES[$key])) {
        return null;
    }
    $cat = PORTFOLIO_CATEGORIES[$key];
    $cat['key'] = $key;
    return $cat;
}

/**
 * Cari satu project berdasarkan slug di seluruh kategori.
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
 * Hitung total seluruh project di semua kategori.
 */
function total_portfolio_projects(): int
{
    $sum = 0;
    foreach (PORTFOLIO_CATEGORIES as $cat) {
        $sum += count($cat['projects']);
    }
    return $sum;
}

/**
 * Tentukan tujuan tombol aksi di tabel project.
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
            'label'    => $isExternal ? 'Buka Website' : 'Halaman Utama',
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
