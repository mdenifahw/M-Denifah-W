# 👨‍💻 Developer Notes & Commit Log — M. Denifah Wirayudha Portfolio

> Dokumen teknis khusus developer/maintainer untuk mencatat **riwayat setiap commit & push**, arsitektur **PHP Native di Vercel Serverless**, panduan pengelolaan konten, keamanan formulir kontak, serta *checklist* sebelum melakukan `git push`.

- **Repositori GitHub**: [`mdenifahw/M-Denifah-W`](https://github.com/mdenifahw/M-Denifah-W)
- **Production URL (Vercel)**: [`https://mdenifahw.vercel.app`](https://mdenifahw.vercel.app)
- **Branch Utama**: `main` *(terhubung dengan Auto-Deploy Vercel)*
- **Runtime Produksi**: `vercel-php@0.7.4` *(PHP Native 8.1 – 8.5, tanpa framework)*

---

## 📑 Daftar Isi

1. [Alur Pengembangan (GitHub → Vercel)](#-1-alur-pengembangan-github--vercel)
2. [Riwayat Commit & Log Perubahan](#-2-riwayat-commit--log-perubahan)
3. [Standar Commit & Template Log Baru](#-3-standar-commit--template-log-baru)
4. [Arsitektur Routing: Lokal vs Vercel](#-4-arsitektur-routing-lokal-vs-vercel)
5. [Panduan Update Konten (`includes/data.php`)](#-5-panduan-update-konten-includesdataphp)
6. [Arsitektur Keamanan & Formulir Kontak](#-6-arsitektur-keamanan--formulir-kontak)
7. [Cache-Busting, Aset & Modul JavaScript](#-7-cache-busting-aset--modul-javascript)
8. [Checklist Pra-Push & Troubleshooting](#-8-checklist-pra-push--troubleshooting)

---

## 🔄 1. Alur Pengembangan (GitHub → Vercel)

```mermaid
flowchart LR
    A["Pengembangan Lokal<br/>(Laragon / php -S)"] --> B["Verifikasi & Cek Sintaks<br/>(php -l & Uji Browser)"]
    B --> C["git add & git commit<br/>+ Update DEVELOPER_NOTES.md"]
    C --> D["git push origin main<br/>(GitHub)"]
    D --> E["Vercel Auto-Build<br/>(vercel-php@0.7.4)"]
    E --> F["Live Production<br/>(mdenifahw.vercel.app)"]
```

Setiap `push` ke branch `main` di GitHub akan otomatis memicu build dan deployment baru di Vercel berdasarkan konfigurasi [`vercel.json`](vercel.json) dan pengecualian di [`.vercelignore`](.vercelignore).

---

## 📜 2. Riwayat Commit & Log Perubahan

### Ringkasan Singkat Semua Commit

| # | Tanggal (WIB) | Commit | Pesan Commit Asli | Kategori | Ringkasan Aktual |
| :-: | :--- | :--- | :--- | :--- | :--- |
| 5 | `28 Des 2026, 14:44` | [`fb4a31d`](https://github.com/mdenifahw/M-Denifah-W/commit/fb4a31d8a4f9aa21ef0aeed36acd356520b079e6) | `Perbaikan pesan Kontak` | `fix` | Perbaikan parsing body POST AJAX di Vercel Serverless, fallback env `REDIRECT_*`, dan penambahan `.vercelignore`. |
| 4 | `28 Des 2026, 11:58` | [`b7e95a6`](https://github.com/mdenifahw/M-Denifah-W/commit/b7e95a6281b9c6c4940e3a8f3c806b734ee0b420) | `Tambah project Software Engineer` | `feat` | Penambahan project **My Nobo**, **My iCam**, **Defostore**, **My Koran**, migrasi ikon Home ke CDN, dan perapian nama aset gambar. |
| 3 | `16 Des 2026, 06:19` | [`dabb9d0`](https://github.com/mdenifahw/M-Denifah-W/commit/dabb9d09cfef89611205ffec6cf99ed8600f2ad6) | `tambah fitur login` *(lihat catatan)* | `feat` / `refactor` | Restrukturisasi portofolio menjadi 4 divisi + halaman `category.php`, peningkatan UI/animasi, dan dukungan `.env` + multi-alias env vars. |
| 2 | `13 Des 2026, 16:35` | [`ef7a851`](https://github.com/mdenifahw/M-Denifah-W/commit/ef7a851997ae58dac7496261b25e61796b12f8ab) | `Upload full` | `feat` | Upload kode sumber penuh website portfolio (PHP Native, CSS, JS, aset gambar, halaman detail project, form kontak, dan konfigurasi Vercel). |
| 1 | `13 Des 2026, 16:28` | [`8c4c90e`](https://github.com/mdenifahw/M-Denifah-W/commit/8c4c90e9eb543bc73579baf9007298e12e2fb1ad) | `first commit` | `chore` | Inisialisasi repositori GitHub dengan file `README.md` awal. |

---

### Detail Penjelasan Setiap Commit (Terbaru → Terlama)

#### Commit #5 — [`fb4a31d`](https://github.com/mdenifahw/M-Denifah-W/commit/fb4a31d8a4f9aa21ef0aeed36acd356520b079e6) · `Perbaikan pesan Kontak`
- **Waktu**: Senin, 28 Desember 2026 — 14:44 WIB
- **Author**: M Denifah Wirayudha
- **File yang diubah** (5 file: `+46 / -8`):
  - `api/send-message.php`, `assets/js/main.js`, `includes/config.php`, `.gitignore`, `.vercelignore` *(baru)*
- **Penjelasan Teknis**:
  - **Fix CGI/Serverless POST Payload**: Pada runtime `vercel-php`, request `multipart/form-data` dari `FormData` terkadang tidak otomatis ter-populate ke `$_POST`. Diperbaiki dari dua sisi:
    1. Frontend (`assets/js/main.js`) mengirim payload sebagai `URLSearchParams` dengan header `application/x-www-form-urlencoded;charset=UTF-8`.
    2. Backend (`api/send-message.php`) menambahkan fallback membaca `php://input` (mendukung JSON maupun `parse_str` urlencoded) apabila `$_POST` kosong.
  - **Stabilisasi CSRF Secret & Env Loader (`includes/config.php`)**:
    - Menambahkan pengecekan `$_SERVER['REDIRECT_' . $key]` pada fungsi `env_value()`.
    - Mengganti fallback salt `APP_SECRET` dari `__FILE__` (yang path-nya dapat berbeda antar instance serverless) menjadi konstanta stabil `'mdenifahw-vercel-salt'`.
    - Memperbarui `ASSET_VERSION` menjadi `20261228-2`.
  - **Keamanan Deploy**: Menambahkan `.vercelignore` dan entri `.env*` di `.gitignore` agar file kredensial lokal tidak ikut ter-commit atau terunggah ke Vercel.

---

#### Commit #4 — [`b7e95a6`](https://github.com/mdenifahw/M-Denifah-W/commit/b7e95a6281b9c6c4940e3a8f3c806b734ee0b420) · `Tambah project Software Engineer`
- **Waktu**: Senin, 28 Desember 2026 — 11:58 WIB
- **Author**: M Denifah Wirayudha
- **File yang diubah** (20 file: `+123 / -36`)
- **Penjelasan Teknis**:
  - **Penambahan 4 Project Baru** di divisi `software-engineer` pada `includes/data.php`:
    - **My Nobo** (Mobile App · Kotlin) + `images/2.4 My Nobo.png` + `downloads/MyNobo-Release-Notes.txt`
    - **My iCam** (Mobile App · Kotlin & Python) + `images/2.3 My iCam.png` + `downloads/MyiCam-Release-Notes.txt`
    - **Defostore** (Web App · PHP Native — `https://defostore.vercel.app/index.html`)
    - **My Koran** (Web App · PHP Native — `https://my-koran-eosin.vercel.app/`)
  - **Optimasi Ukuran Repositori**: Menghapus 5 file gambar ikon teknologi lokal (`images/4.1 Laravel.jpg` s.d. `images/4.5 Google Antigravity.jpg`) dan memindahkan `HOME_TECHNOLOGIES` ke ikon CDN eksternal (konsisten dengan `SKILLS_CATEGORIES`).
  - **Standarisasi Penamaan Aset**:
    - `images/1.3 Logo Pribadi.png` → `images/1.2 Logo Pribadi.png` (diperbarui di `header.php`, `footer.php`, `index.php`).
    - Cover kategori diubah ke prefiks `BG `: `BG Software Engineer.png`, `BG Embedded System & IoT.png`, `BG Networking.jpg`, `BG Artificial Intelligence.png`.
  - Memperbarui `ASSET_VERSION` menjadi `20261228-1`.

---

#### Commit #3 — [`dabb9d0`](https://github.com/mdenifahw/M-Denifah-W/commit/dabb9d09cfef89611205ffec6cf99ed8600f2ad6) · `tambah fitur login`
- **Waktu**: Rabu, 16 Desember 2026 — 06:19 WIB
- **Author**: M Denifah Wirayudha
- **File yang diubah** (14 file: `+1425 / -260`)
- **Catatan Penting untuk Developer**:
  > ⚠️ Meskipun pesan commit tercatat sebagai `"tambah fitur login"`, perubahan aktual di dalam commit ini **bukan** fitur autentikasi/login, melainkan **upgrade besar struktur Portofolio, UI/animasi, dan konfigurasi environment**.
- **Penjelasan Teknis**:
  - **Halaman Kategori Portofolio Baru**: Menambahkan `category.php` dan entrypoint serverless `api/category.php`, serta mendaftarkannya ke `vercel.json` (`includeFiles` dan route `/category`).
  - **4 Divisi Portofolio**: Merestrukturisasi `includes/data.php` menjadi 4 kategori utama (`software-engineer`, `embedded-iot`, `networking`, `artificial-intelligence`) lengkap dengan gambar cover, banner GIF interaktif, dan tombol *category switcher*.
  - **Peningkatan Visual & Interaktivitas**: Pembaruan besar pada `assets/css/style.css` (+693 baris) dan `assets/js/main.js` (+200 baris) termasuk animasi *bi-directional scroll reveal*, *scroll progress*, *spotlight glow* mengikuti kursor, dan penyempurnaan *Skills* filter.
  - **Fleksibilitas Konfigurasi (`includes/config.php`)**:
    - Menambahkan dukungan pembacaan file `.env` lokal.
    - Menambahkan fungsi `first_env()` untuk mendukung beberapa nama alias variabel lingkungan (`NOTIFY_TOKEN`, `TELEGRAM_BOT_TOKEN`, `BOT_TOKEN`, `TG_BOT_TOKEN`, dst.).
    - Memperbarui `asset_url()` agar URL eksternal (`http://`, `https://`, `data:`) dikembalikan apa adanya tanpa di-encode.
  - Memperbarui `ASSET_VERSION` menjadi `20261216-2`.

---

#### Commit #2 — [`ef7a851`](https://github.com/mdenifahw/M-Denifah-W/commit/ef7a851997ae58dac7496261b25e61796b12f8ab) · `Upload full`
- **Waktu**: Minggu, 13 Desember 2026 — 16:35 WIB
- **Author**: M Denifah Wirayudha
- **File yang diubah** (34 file baru: `+4362 baris`)
- **Penjelasan Teknis**:
  - Membangun fondasi lengkap website portfolio berbasis **PHP Native**:
    - Halaman utama *single-page* (`index.php`), halaman detail project (`project.php`), dan file redirector (`portofolio.php`, `skills.php`, `experience.php`, `contact.php`).
    - Komponen modular di `includes/`: `config.php`, `data.php`, `header.php`, `footer.php`, `gallery.php`, dan `secrets.example.php`.
    - Serverless entrypoint Vercel di `api/`: `index.php`, `project.php`, `send-message.php`, dan konfigurasi `vercel.json`.
    - Stylesheet responsif (`assets/css/style.css`) dan Vanilla JS (`assets/js/main.js`).
    - Aset awal di `images/` (foto profil, logo, ikon sosmed, preview GTBS & My Money) dan `downloads/MyMoney-Release-Notes.txt`.

---

#### Commit #1 — [`8c4c90e`](https://github.com/mdenifahw/M-Denifah-W/commit/8c4c90e9eb543bc73579baf9007298e12e2fb1ad) · `first commit`
- **Waktu**: Minggu, 13 Desember 2026 — 16:28 WIB
- **Author**: M Denifah Wirayudha
- **File yang diubah** (1 file: `README.md`)
- **Penjelasan Teknis**:
  - Inisialisasi repositori GitHub pertama kali dengan menambahkan `README.md`.
  - *(Catatan historis)*: Pada commit awal dan commit #3, baris paling akhir `README.md` sempat mengandung karakter `NULL` (`\x00`, kemungkinan dari perintah `echo >> README.md` di PowerShell Windows ber-encoding UTF-16LE), sehingga `git diff` menganggap `README.md` sebagai file biner. Masalah ini telah dibersihkan saat pembaruan dokumentasi agar `README.md` murni UTF-8 dan dapat di-diff secara normal.

---

## ✍️ 3. Standar Commit & Template Log Baru

Agar riwayat Git ke depan makin mudah dibaca developer lain (maupun diri sendiri di masa depan), gunakan konvensi **Conventional Commits**:

| Prefiks | Kegunaan | Contoh Pesan Commit |
| :--- | :--- | :--- |
| `feat:` | Menambah fitur atau konten/project baru | `feat(portfolio): tambah project Smart Home ESP32` |
| `fix:` | Memperbaiki bug atau kendala produksi | `fix(contact): perbaiki validasi email pada form kontak` |
| `style:` | Perubahan CSS/tampilan tanpa ubah logika | `style(hero): rapikan jarak kartu Polaroid di mobile` |
| `refactor:` | Merapikan struktur kode tanpa ubah perilaku | `refactor(data): pisahkan helper filter project` |
| `perf:` | Optimasi performa atau kompresi aset | `perf(images): kompres ukuran cover divisi ke WebP` |
| `docs:` | Pembaruan `README.md` atau `DEVELOPER_NOTES.md` | `docs: perbarui dokumentasi README dan catatan commit` |
| `chore:` | Konfigurasi repo, `.gitignore`, `vercel.json` | `chore(vercel): update runtime vercel-php` |

### Template Catatan untuk Commit/Push Berikutnya

Salin blok berikut dan tempel di bagian paling atas sub-bab **Detail Penjelasan Setiap Commit** setiap kali selesai melakukan perubahan penting:

```markdown
#### Commit #X — `<short-hash>` · `<tipe>: <judul singkat>`
- **Waktu**: <Hari, DD Bulan YYYY — HH:MM WIB>
- **Author**: M Denifah Wirayudha
- **File yang diubah**: `file1.php`, `file2.css`
- **Penjelasan Teknis**:
  - **Apa yang diubah**: ...
  - **Alasan / Masalah yang diselesaikan**: ...
  - **Dampak di Vercel / Lokal**: (misal: perlu set env var baru / bump `ASSET_VERSION` / tidak ada perubahan config)
```

---

## 🧭 4. Arsitektur Routing: Lokal vs Vercel

Website ini dirancang agar berjalan mulus di **dua lingkungan sekaligus** tanpa perlu mengubah kode saat berpindah dari lokal ke produksi:

1. **Di Lokal (Laragon / Apache / `php -S`)**:
   - Browser langsung mengeksekusi file root seperti `index.php`, `category.php?cat=...`, `project.php?slug=...`, dan `api/send-message.php`.
   - File `portofolio.php`, `skills.php`, `experience.php`, dan `contact.php` masing-masing mengirimkan HTTP `302 Redirect` menuju `index.php#<bagian>`.

2. **Di Vercel (`vercel.json` + `vercel-php@0.7.4`)**:
   - Vercel hanya mengeksekusi serverless functions di dalam direktori `api/*.php`.
   - Setiap file wrapper di `api/` (`api/index.php`, `api/category.php`, `api/project.php`) melakukan:
     ```php
     chdir(dirname(__DIR__));
     require dirname(__DIR__) . '/index.php';
     ```
     sehingga relative path ke `includes/`, `assets/`, dan `images/` tetap konsisten seperti di lokal.
   - Properti `"includeFiles": "{index.php,category.php,project.php,includes/**}"` memastikan file-file root dan `includes/` ikut dibundel ke dalam Lambda/Serverless bundle.
   - Folder statis `/assets/*`, `/images/*`, dan `/downloads/*` dilayani langsung oleh Edge CDN Vercel sesuai aturan `routes` di `vercel.json`.

> **⚠️ Penting untuk Developer**: Jika kamu menambah halaman PHP root baru (misalnya `blog.php`), **wajib** lakukan 3 hal agar tidak 404 di Vercel:
> 1. Buat wrapper `api/blog.php` yang memanggil `require dirname(__DIR__) . '/blog.php';`.
> 2. Tambahkan `blog.php` ke dalam `functions["api/*.php"].includeFiles` di `vercel.json`.
> 3. Tambahkan aturan route `^/blog(\\.php)?$` → `/api/blog.php` di `vercel.json`.

---

## 🗂️ 5. Panduan Update Konten (`includes/data.php`)

Seluruh konten dinamis situs dikelola secara terpusat di [`includes/data.php`](includes/data.php) tanpa memerlukan database SQL.

### A. Menambah Project Baru

Tambahkan entri array baru di dalam `PORTFOLIO_CATEGORIES['<key-divisi>']['projects']`:

```php
[
    'slug'         => 'nama-project-unik',        // URL: project.php?slug=nama-project-unik
    'name'         => 'Nama Project',
    'kind'         => 'mobile',                   // Pilihan: website | mobile | mixed | hardware | design
    'type'         => 'Mobile App',               // Badge jenis project
    'tools'        => 'Kotlin & Firebase',
    'function'     => 'Deskripsi singkat 1 kalimat untuk tabel kategori.',
    'website'      => '',                         // Isi URL jika punya live demo web
    'youtube'      => '',                         // Opsional, dipakai jika kind === 'hardware'
    'summary'      => 'Penjelasan lengkap project di halaman detail.',
    'highlights'   => [
        'Poin fitur utama 1',
        'Poin fitur utama 2',
    ],
    'gallery'      => [
        ['src' => 'images/nama-gambar.png', 'caption' => 'Keterangan gambar'],
    ],
    'gallerySlots' => 3,                          // Jumlah minimal slide (sisa slot tampil sebagai placeholder)
    'download'     => null,                       // Atau array ['label' => '...', 'file' => 'downloads/...', 'note' => '...']
],
```

**Perilaku field `kind` pada `resolve_portfolio_action()` & `project.php`:**
- `website` + `website` terisi → tombol di tabel kategori langsung membuka URL website (`Buka Website` / `Halaman Utama`).
- `mobile` / `mixed` → membuka `project.php?slug=...` dengan tombol demo website (jika ada) dan tombol download (jika `download` tidak `null`).
- `hardware` → membuka `project.php?slug=...` dengan tombol merah **Lihat Video di YouTube** (`youtube`).
- `design` → membuka `project.php?slug=...` dengan tata letak khusus fokus galeri desain (*design showcase*).

### B. Mengganti File Unduhan Aplikasi (`.txt` → `.apk`)
1. Letakkan file `.apk` di folder `downloads/` (perhatikan batas ukuran file GitHub 100 MB; jika file besar disarankan gunakan GitHub Releases dan tautkan URL eksternalnya).
2. Perbarui nilai `'file'` dan `'note'` pada key `'download'` project terkait di `includes/data.php`.

### C. Menambah Skills atau Experience
- **Skills**: Tambahkan item ke `SKILLS_CATEGORIES` (`bahasa-komputer`, `framework`, `software`, `artificial-intelligence`) menggunakan URL SVG/PNG CDN aktif (misal Devicon / Simple Icons / Dashboard Icons).
- **Kerja & Organisasi**: Tambahkan item ke `WORK_EXPERIENCES` (set `'active' => true` untuk status masih berjalan).
- **Event**: Tambahkan baris baru ke `EVENT_EXPERIENCES` (otomatis terindeks oleh fitur *live search* di bagian Experience).

---

## 🔐 6. Arsitektur Keamanan & Formulir Kontak

Alur pengiriman pesan kontak diatur di [`includes/config.php`](includes/config.php) dan [`api/send-message.php`](api/send-message.php) (serta fallback POST non-JS di `index.php`):

1. **Stateless HMAC-SHA256 CSRF Token (`csrf_token()` & `verify_csrf_token()`)**:
   - Format token: `<unix_timestamp>.<hmac_sha256(timestamp, APP_SECRET)>`.
   - Tidak membutuhkan PHP `$_SESSION` sehingga 100% kompatibel dengan lingkungan *stateless serverless* Vercel.
   - Masa berlaku token: **12 jam** (toleransi *clock skew* -5 detik).
2. **Honeypot Anti-Spam**:
   - Field tersembunyi `website_url`. Jika terisi (indikasi bot), server mengembalikan respons sukses palsu tanpa mengirim notifikasi.
3. **Rate Limiting Berbasis Cookie**:
   - Cookie `mdw_last_sent` (`HttpOnly`, `SameSite=Lax`, `Secure` saat HTTPS) membatasi jeda pengiriman minimal **12 detik** antar pesan.
4. **Validasi Input**:
   - Email divalidasi dengan `filter_var(..., FILTER_VALIDATE_EMAIL)`.
   - Panjang pesan minimal **5 karakter** dan maksimal **2000 karakter** (`mb_strlen` UTF-8).
   - Seluruh output disanitasi menggunakan `htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')`.
5. **Prioritas Pembacaan Environment Variables (`env_value()` & `first_env()`)**:
   - Urutan prioritas: `getenv($key, true)` → `getenv($key)` → `$_ENV` → `$_SERVER` → `$_SERVER['REDIRECT_' . $key]` → `includes/secrets.php` → `.env`.
   - Alias yang dikenali otomatis:
     - Token: `NOTIFY_TOKEN`, `TELEGRAM_BOT_TOKEN`, `BOT_TOKEN`, `TG_BOT_TOKEN`
     - Chat ID: `NOTIFY_CHAT_ID`, `TELEGRAM_CHAT_ID`, `CHAT_ID`, `TG_CHAT_ID`
     - Secret: `APP_SECRET`

---

## ⚡ 7. Cache-Busting, Aset & Modul JavaScript

### Helper Aset (`includes/config.php`)
- `asset_url(string $path)`: Mengembalikan URL eksternal (`http://`, `https://`, `data:`) apa adanya, sedangkan path lokal di-encode per segmen (`rawurlencode`) agar nama file dengan spasi atau tanda kurung (contoh: `1.2 Logo Pribadi.png`, `2.1 My Money (full).png`) selalu aman di semua browser dan server.
- `versioned_asset(string $path)`: Menambahkan query string `?v=<filemtime>` (atau fallback `ASSET_VERSION`) untuk mencegah browser memuat CSS/JS lama dari cache.

### Daftar Modul di [`assets/js/main.js`](assets/js/main.js)

| Modul | Mekanisme / API | Fungsi |
| :--- | :--- | :--- |
| 1. Popover Polyfill | Feature check `Object.hasOwn(HTMLElement.prototype, 'popover')` | Memuat polyfill `@oddbird/popover-polyfill` secara kondisional untuk browser lama. |
| 2. Responsive Navbar | `ResizeObserver` + Popover API | Otomatis beralih antara navbar horizontal (*wide*) dan menu popover (*mobile*) berdasarkan lebar aktual konten. |
| 3. Single-Page Scroll-Spy | `IntersectionObserver` + scroll bottom check | Menandai tautan navigasi yang sedang aktif (`is-active` & `aria-current="location"`). |
| 4. Project Gallery Carousel | Scroll Snap + tombol prev/next + dots | Navigasi slide galeri foto project dengan sinkronisasi indikator dan aksesibilitas `aria-live`. |
| 5. Skills Filter & Tooltip | Event delegation & atribut `data-skill-filter` | Memfilter grid ikon keahlian per kategori dan menampilkan nama skill saat di-tap di layar sentuh. |
| 6. Event Live Filter | Input listener `#event-filter` | Pencarian real-time tabel pengalaman event berdasarkan peran, nama acara, atau periode. |
| 7. Contact AJAX Form | `fetch()` + `URLSearchParams` | Validasi sisi klien dan pengiriman asinkron ke `/api/send-message.php` tanpa reload halaman. |
| 8. Scroll Reveal & Spotlight | `IntersectionObserver` + pointer coordinates | Animasi muncul dua arah, *scroll progress*, dan efek *spotlight glow* (menghormati `prefers-reduced-motion`). |

---

## ✅ 8. Checklist Pra-Push & Troubleshooting

### Checklist Sebelum `git push origin main`

- [ ] **Cek sintaks PHP** di seluruh file sebelum commit:
  ```bash
  find . -name "*.php" -not -path "./.git/*" -exec php -l {} \;
  ```
- [ ] **Bump `ASSET_VERSION`** di `includes/config.php` jika melakukan perubahan besar pada `assets/css/style.css` atau `assets/js/main.js`.
- [ ] **Pastikan tidak ada kredensial sensitif** yang ikut ter-stage (`git status` — pastikan `includes/secrets.php` dan `.env` tidak muncul).
- [ ] **Cek ukuran file gambar baru** di `images/` (usahakan terkompresi agar waktu muat halaman & ukuran deploy Vercel tetap ringan; perhatikan saat ini beberapa gambar `BG *.png` berukuran 2–5 MB dan berpotensi dioptimasi ke WebP/JPG di masa mendatang).
- [ ] **Cek `vercel.json`** jika menambah halaman PHP baru atau endpoint API baru.
- [ ] **Catat perubahan penting** pada bagian [Riwayat Commit](#-2-riwayat-commit--log-perubahan) di file ini.

### Troubleshooting Umum

| Gejala / Masalah | Kemungkinan Penyebab | Solusi |
| :--- | :--- | :--- |
| Form Contact muncul *"layanan pesan sedang tidak tersedia"* di Vercel | `NOTIFY_TOKEN` / `NOTIFY_CHAT_ID` belum diset atau baru ditambahkan tanpa redeploy. | Cek *Vercel → Settings → Environment Variables* (pastikan dicentang untuk *Production*), lalu lakukan **Redeploy**. |
| Form Contact mengembalikan `403 Sesi form sudah kedaluwarsa` | Tab halaman dibuka lebih dari 12 jam atau `APP_SECRET` berubah di tengah sesi. | Muat ulang halaman (`F5`) untuk mendapatkan token CSRF baru; pastikan `APP_SECRET` konsisten di Vercel Env. |
| Halaman PHP baru jalan di lokal tapi `404` di Vercel | File belum dibuatkan wrapper di `api/` atau belum didaftarkan di `vercel.json`. | Buat wrapper di `api/<halaman>.php`, tambahkan ke `includeFiles`, dan tambah rule di `routes` pada `vercel.json`. |
| Perubahan CSS/JS belum terlihat setelah deploy | Cache browser atau CDN masih menyimpan aset lama. | Naikkan konstanta `ASSET_VERSION` di `includes/config.php` lalu lakukan hard refresh (`Ctrl+Shift+R`). |
| `git diff README.md` menampilkan `Binary files differ` | File mengandung karakter `NULL` (`\x00`) atau encoding UTF-16LE dari terminal Windows. | Simpan ulang file dengan encoding **UTF-8 (without BOM)** dan hindari `echo ... >> file.md` di PowerShell lama. |
