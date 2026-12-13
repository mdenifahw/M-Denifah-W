<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Portfolio';
$activePage = 'home';
$isSinglePage = true;
$hideStandardFooter = true;

// Fallback pengiriman form Contact jika JavaScript dinonaktifkan
$formFeedback = null;
$oldEmail = '';
$oldMessage = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $honeypot = trim((string) ($_POST['website_url'] ?? ''));
    $token = isset($_POST['csrf_token']) ? (string) $_POST['csrf_token'] : null;
    $oldEmail = trim((string) ($_POST['email'] ?? ''));
    $oldMessage = trim((string) ($_POST['message'] ?? ''));

    if ($honeypot !== '') {
        $formFeedback = ['ok' => true, 'message' => 'Pesan berhasil dikirim!'];
        $oldEmail = '';
        $oldMessage = '';
    } elseif (!verify_csrf_token($token)) {
        $formFeedback = ['ok' => false, 'message' => 'Sesi form sudah kedaluwarsa. Silakan muat ulang halaman dan kirim kembali.'];
    } else {
        $formFeedback = process_contact_message($oldEmail, $oldMessage);
        if ($formFeedback['ok']) {
            $oldEmail = '';
            $oldMessage = '';
        }
    }
}

$tokenValue = csrf_token();

require __DIR__ . '/includes/header.php';
?>

<main id="main-content" class="page-main single-page-main">

  <!-- ======================================================================
       SECTION 1: HOME
       ====================================================================== -->
  <section id="home" class="page-section hero-section" data-section="home" aria-labelledby="hero-heading">
    <div class="container hero-grid">
      <!-- Kolom Kiri: Sapaan, Deskripsi & Marquee Tools -->
      <div class="hero-content">
        <p class="eyebrow-line">WELCOME TO MY WEBSITE</p>

        <h1 id="hero-heading" class="hero-title">
          HI, I’M <span class="text-gradient">DENIFAH</span>
        </h1>

        <p class="hero-subtitle">Here you will know about me</p>

        <p class="hero-bio">
          Here you can find an overview of my education, skills, technical project portfolio, as well as my organizational and work experience.
        </p>

        <div class="hero-meta-tags" aria-label="Ringkasan Profil">
          <span class="meta-chip"><?= e(SITE_ROLE) ?></span>
          <span class="meta-chip">Web, Mobile &amp; IoT</span>
        </div>

        <div class="hero-actions">
          <a href="#portofolio" class="btn btn-primary btn-lg">
            <span>Explore Profile</span>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M12 5v14"></path>
              <path d="m19 12-7 7-7-7"></path>
            </svg>
          </a>
          <a href="#contact" class="btn btn-ghost btn-lg">Hubungi Saya</a>
        </div>

        <!-- Technologies Marquee (Bergerak dari kanan ke kiri) -->
        <div class="tech-block" aria-labelledby="tech-heading">
          <div class="tech-block-head">
            <h2 id="tech-heading" class="tech-heading">Technologies I work with</h2>
          </div>

          <div class="tech-marquee" id="tech-marquee">
            <div class="tech-marquee-track" id="tech-marquee-track">
              <ul class="tech-marquee-group">
                <?php foreach (HOME_TECHNOLOGIES as $tech): ?>
                  <li class="tech-card" title="<?= e($tech['name'] . ' — ' . $tech['tag']) ?>">
                    <div class="tech-icon-box">
                      <img
                        src="<?= e(asset_url($tech['image'])) ?>"
                        alt="<?= e($tech['name']) ?>"
                        loading="lazy"
                        width="40"
                        height="40"
                      >
                    </div>
                    <span class="tech-name"><?= e($tech['name']) ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>

              <ul class="tech-marquee-group" aria-hidden="true">
                <?php foreach (HOME_TECHNOLOGIES as $tech): ?>
                  <li class="tech-card">
                    <div class="tech-icon-box">
                      <img
                        src="<?= e(asset_url($tech['image'])) ?>"
                        alt=""
                        loading="lazy"
                        width="40"
                        height="40"
                      >
                    </div>
                    <span class="tech-name"><?= e($tech['name']) ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <!-- Kolom Kanan: Foto Semi Formal 1 dalam Bingkai Polaroid + Aura Biru -->
      <div class="hero-visual">
        <div class="polaroid-stage">
          <div class="aura-layer aura-outer" aria-hidden="true"></div>
          <div class="aura-layer aura-inner" aria-hidden="true"></div>
          <div class="aura-ring" aria-hidden="true"></div>

          <figure class="polaroid-frame polaroid-tilt-right">
            <div class="polaroid-photo-wrap">
              <img
                src="<?= e(asset_url('images/1. Pose Semi Formal.jpeg')) ?>"
                alt="Foto semi formal M. Denifah Wirayudha"
                class="polaroid-photo"
                fetchpriority="high"
                width="480"
                height="600"
              >
            </div>
            <figcaption class="polaroid-caption">
              <span class="polaroid-handwriting"><?= e(SITE_FULL_NAME) ?></span>
              <span class="polaroid-stamp">Sistem Komputer</span>
            </figcaption>
          </figure>
        </div>
      </div>
    </div>
  </section>

  <!-- ======================================================================
       SECTION 2: PORTOFOLIO
       ====================================================================== -->
  <section id="portofolio" class="page-section section-band section-divider" data-section="portofolio" aria-labelledby="portfolio-section-title">
    <div class="container portfolio-layout">
      <!-- Kolom Kiri: Foto Semi Formal 2 + Ringkasan Profil (mengisi ruang bawah secara seimbang di desktop) -->
      <aside class="portfolio-aside" aria-label="Profil dan Foto Portofolio">
        <div class="portfolio-aside-inner">
          <div class="section-intro-left">
            <h2 id="portfolio-section-title" class="page-title">Portofolio</h2>
            <p class="page-lead">
              Daftar project aplikasi, alat berbasis mikrokontroler, dan desain teknis yang pernah saya bangun selama kuliah maupun di luar kampus.
            </p>
          </div>

          <div class="polaroid-stage polaroid-stage-compact">
            <div class="aura-layer aura-outer" aria-hidden="true"></div>
            <div class="aura-layer aura-inner" aria-hidden="true"></div>
            <div class="aura-ring" aria-hidden="true"></div>

            <figure class="polaroid-frame polaroid-tilt-left">
              <div class="polaroid-photo-wrap">
                <img
                  src="<?= e(asset_url('images/1.1 Pose Semi Formal (2).jpeg')) ?>"
                  alt="Foto semi formal kedua M. Denifah Wirayudha"
                  class="polaroid-photo"
                  loading="lazy"
                  width="420"
                  height="525"
                >
              </div>
              <figcaption class="polaroid-caption">
                <span class="polaroid-handwriting">M. Denifah W.</span>
                <span class="polaroid-stamp">Tangerang</span>
              </figcaption>
            </figure>
          </div>

          <!-- Kartu Catatan Profil & Ringkasan Project agar area bawah foto tidak kosong di Desktop -->
          <div class="profile-notes-card">
            <h3 class="profile-notes-title">Sekilas Tentang Saya</h3>
            <dl class="profile-notes-list">
              <?php foreach (PORTFOLIO_PROFILE_NOTES as $note): ?>
                <div class="profile-note-row">
                  <dt><?= e($note['label']) ?></dt>
                  <dd><?= e($note['value']) ?></dd>
                </div>
              <?php endforeach; ?>
            </dl>

            <div class="aside-stats" aria-label="Jumlah Project per Kategori">
              <div class="stat-pill">
                <strong><?= count(PORTFOLIO_CATEGORIES['software']['projects']) ?></strong>
                <span>Software</span>
              </div>
              <div class="stat-pill">
                <strong><?= count(PORTFOLIO_CATEGORIES['hardware']['projects']) ?></strong>
                <span>Hardware</span>
              </div>
              <div class="stat-pill">
                <strong><?= count(PORTFOLIO_CATEGORIES['design']['projects']) ?></strong>
                <span>Design</span>
              </div>
            </div>

            <a href="#contact" class="profile-notes-cta">
              <span>Ingin berdiskusi soal project? Kirim pesan</span>
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14"></path>
                <path d="m12 5 7 7-7 7"></path>
              </svg>
            </a>
          </div>
        </div>
      </aside>

      <!-- Kolom Kanan: 3 Tabel Project -->
      <div class="portfolio-tables-stack">
        <?php foreach (PORTFOLIO_CATEGORIES as $catKey => $category): ?>
          <?php $isScrollable = count($category['projects']) > 3; ?>
          <section class="surface-card table-card" aria-labelledby="heading-<?= e($catKey) ?>">
            <header class="card-header">
              <div>
                <h3 id="heading-<?= e($catKey) ?>" class="card-title"><?= e($category['title']) ?></h3>
                <p class="card-subtitle"><?= e($category['subtitle']) ?></p>
              </div>
            </header>

            <div
              class="table-wrapper<?= $isScrollable ? ' is-scrollable' : '' ?>"
              tabindex="0"
              role="region"
              aria-labelledby="heading-<?= e($catKey) ?>"
            >
              <table class="data-table portfolio-table">
                <caption class="visually-hidden"><?= e($category['title'] . ' — ' . $category['subtitle']) ?></caption>
                <thead>
                  <tr>
                    <th scope="col">Project</th>
                    <th scope="col">Jenis</th>
                    <th scope="col">Tools</th>
                    <th scope="col">Fungsi</th>
                    <th scope="col" class="col-action">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($category['projects'] as $project): ?>
                    <?php $action = resolve_portfolio_action($project); ?>
                    <tr>
                      <th scope="row" class="cell-primary">
                        <span class="project-name"><?= e($project['name']) ?></span>
                      </th>
                      <td data-label="Jenis">
                        <span class="type-badge"><?= e($project['type']) ?></span>
                      </td>
                      <td data-label="Tools">
                        <span class="tools-text"><?= e($project['tools']) ?></span>
                      </td>
                      <td data-label="Fungsi" class="cell-desc">
                        <?= e($project['function']) ?>
                      </td>
                      <td data-label="Aksi" class="col-action">
                        <a
                          href="<?= e($action['href']) ?>"
                          class="btn btn-table-action"
                          <?= $action['external'] ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                        >
                          <span><?= e($action['label']) ?></span>
                          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M7 17 17 7"></path>
                            <path d="M7 7h10v10"></path>
                          </svg>
                        </a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </section>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ======================================================================
       SECTION 3: SKILLS
       ====================================================================== -->
  <section id="skills" class="page-section section-band section-divider" data-section="skills" aria-labelledby="skills-section-title">
    <div class="container">
      <header class="section-head-simple">
        <div>
          <h2 id="skills-section-title" class="page-title">Skills</h2>
          <p class="page-lead">
            Perangkat lunak, mikrokontroler, dan perangkat jaringan yang biasa saya gunakan dalam perkuliahan maupun pengerjaan project.
          </p>
        </div>
      </header>

      <div class="stacked-tables">
        <?php foreach (SKILLS_CATEGORIES as $group): ?>
          <?php $isScrollable = count($group['items']) > 4; ?>
          <section
            id="<?= e($group['id']) ?>"
            class="surface-card table-card"
            aria-labelledby="title-<?= e($group['id']) ?>"
          >
            <header class="card-header">
              <div>
                <h3 id="title-<?= e($group['id']) ?>" class="card-title"><?= e($group['title']) ?></h3>
                <p class="card-subtitle"><?= e($group['subtitle']) ?></p>
              </div>
            </header>

            <div
              class="table-wrapper<?= $isScrollable ? ' is-scrollable' : '' ?>"
              tabindex="0"
              role="region"
              aria-labelledby="title-<?= e($group['id']) ?>"
            >
              <table class="data-table skills-table">
                <caption class="visually-hidden"><?= e($group['title']) ?></caption>
                <thead>
                  <tr>
                    <th scope="col">Skill / Tool</th>
                    <th scope="col">Kategori</th>
                    <th scope="col">Penggunaan</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($group['items'] as $skill): ?>
                    <tr>
                      <th scope="row" class="cell-primary">
                        <span class="skill-name"><?= e($skill['name']) ?></span>
                      </th>
                      <td data-label="Kategori">
                        <span class="type-badge"><?= e($skill['category']) ?></span>
                      </td>
                      <td data-label="Penggunaan" class="cell-desc">
                        <?= e($skill['focus']) ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </section>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ======================================================================
       SECTION 4: EXPERIENCE
       ====================================================================== -->
  <section id="experience" class="page-section section-band section-divider" data-section="experience" aria-labelledby="experience-section-title">
    <div class="container">
      <header class="section-head-simple">
        <div>
          <h2 id="experience-section-title" class="page-title">Experience</h2>
          <p class="page-lead">
            Pengalaman kerja, jabatan organisasi masa sekolah, serta keterlibatan operasional di berbagai kegiatan event lari dan kepanitiaan.
          </p>
        </div>
      </header>

      <div class="stacked-tables">
        <!-- Tabel 1: Pengalaman Kerja / Jabatan -->
        <section class="surface-card table-card" aria-labelledby="work-exp-title">
          <header class="card-header">
            <div>
              <h3 id="work-exp-title" class="card-title">Pengalaman Kerja / Jabatan yang Pernah Diduduki</h3>
              <p class="card-subtitle">Riwayat pekerjaan dan kepengurusan organisasi</p>
            </div>
          </header>

          <div class="table-wrapper" tabindex="0" role="region" aria-labelledby="work-exp-title">
            <table class="data-table experience-work-table">
              <caption class="visually-hidden">Daftar pengalaman kerja dan jabatan yang pernah diduduki</caption>
              <thead>
                <tr>
                  <th scope="col">Perusahaan / Organisasi</th>
                  <th scope="col">Lingkup</th>
                  <th scope="col">Jabatan</th>
                  <th scope="col">Periode</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach (WORK_EXPERIENCES as $item): ?>
                  <tr>
                    <th scope="row" class="cell-primary">
                      <div class="entity-cell">
                        <span><?= e($item['entity']) ?></span>
                        <?php if (!empty($item['active'])): ?>
                          <span class="status-live">Sekarang</span>
                        <?php endif; ?>
                      </div>
                    </th>
                    <td data-label="Lingkup">
                      <span class="type-badge"><?= e($item['entityType']) ?></span>
                    </td>
                    <td data-label="Jabatan" class="cell-role">
                      <?= e($item['role']) ?>
                    </td>
                    <td data-label="Periode" class="cell-period">
                      <?= e($item['period']) ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </section>

        <!-- Tabel 2: Pengalaman Organisasi & Event -->
        <section class="surface-card table-card" aria-labelledby="org-exp-title">
          <header class="card-header card-header-wrap">
            <div>
              <h3 id="org-exp-title" class="card-title">Pengalaman Berorganisasi &amp; Event</h3>
              <p class="card-subtitle">Penugasan lapangan sebagai Marshal, Refreshment, Logistik, Human Directional Signs, dan Cut Off Point</p>
            </div>

            <search class="table-search">
              <label for="event-filter" class="visually-hidden">Cari nama event, peran, atau tahun</label>
              <input
                type="search"
                id="event-filter"
                name="event_filter"
                class="search-input"
                placeholder="Cari event atau peran..."
                autocorrect="off"
                autocapitalize="none"
                spellcheck="false"
              >
            </search>
          </header>

          <div class="table-wrapper is-scrollable is-scrollable-tall" tabindex="0" role="region" aria-labelledby="org-exp-title">
            <table class="data-table experience-event-table" id="event-table">
              <caption class="visually-hidden">Daftar pengalaman berorganisasi dan kepanitiaan event</caption>
              <thead>
                <tr>
                  <th scope="col" class="col-no">No</th>
                  <th scope="col">Peran</th>
                  <th scope="col">Event</th>
                  <th scope="col">Periode</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach (EVENT_EXPERIENCES as $ev): ?>
                  <?php
                    $roleLower = strtolower($ev['role']);
                    $roleTone = 'role-default';
                    if (str_contains($roleLower, 'marshal')) {
                        $roleTone = 'role-marshal';
                    } elseif (str_contains($roleLower, 'refreshment')) {
                        $roleTone = 'role-refreshment';
                    } elseif (str_contains($roleLower, 'logistik')) {
                        $roleTone = 'role-logistik';
                    } elseif (str_contains($roleLower, 'cut off')) {
                        $roleTone = 'role-cutoff';
                    }
                  ?>
                  <tr data-search="<?= e(strtolower($ev['role'] . ' ' . $ev['event'] . ' ' . $ev['period'])) ?>">
                    <td data-label="No" class="col-no"><?= sprintf('%02d', (int) $ev['no']) ?></td>
                    <td data-label="Peran">
                      <span class="role-pill <?= e($roleTone) ?>"><?= e($ev['role']) ?></span>
                    </td>
                    <th scope="row" class="cell-primary">
                      <?= e($ev['event']) ?>
                    </th>
                    <td data-label="Periode" class="cell-period">
                      <?= e($ev['period']) ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            <p id="event-empty-state" class="empty-filter-msg" hidden role="status">
              Tidak ada event yang cocok dengan pencarian tersebut.
            </p>
          </div>
        </section>
      </div>
    </div>
  </section>

  <!-- ======================================================================
       SECTION 5: CONTACT (Tanpa Kotak Pembungkus — Menyatu Korporat Profesional)
       ====================================================================== -->
  <section id="contact" class="page-section contact-band" data-section="contact" aria-labelledby="contact-heading">
    <div class="container">
      <div class="contact-shell">
        <!-- Bagian Kiri: Logo, Nama & Copyright -->
        <div class="contact-col-brand">
          <div class="contact-identity">
            <span class="contact-logo-box">
              <img
                src="<?= e(asset_url('images/1.3 Logo Pribadi.png')) ?>"
                alt="Logo <?= e(SITE_NAME) ?>"
                width="60"
                height="60"
              >
            </span>
            <div>
              <h2 id="contact-heading" class="contact-brand-title"><?= e(SITE_NAME) ?></h2>
              <p class="contact-brand-role"><?= e(SITE_ROLE) ?></p>
            </div>
          </div>
          <p class="contact-copyright"><?= e(SITE_COPYRIGHT) ?></p>
        </div>

        <!-- Bagian Tengah: Logo Aplikasi Social Media (A: Gmail, B: LinkedIn, C: GitHub, D: Instagram) -->
        <div class="contact-col-social" aria-label="Tautan Media Sosial">
          <div class="social-grid-2x2">
            <?php foreach (SOCIAL_LINKS as $social): ?>
              <a
                href="<?= e($social['url']) ?>"
                class="social-tile"
                <?= $social['external'] ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                aria-label="<?= e($social['label'] . ' — ' . $social['hint']) ?>"
                title="<?= e($social['label']) ?>"
              >
                <span class="social-tile-icon">
                  <img
                    src="<?= e(asset_url($social['icon'])) ?>"
                    alt="<?= e($social['label']) ?>"
                    width="30"
                    height="30"
                  >
                </span>
                <span class="social-tile-label"><?= e($social['label']) ?></span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Bagian Kanan: Kotak Kirim Pesan -->
        <div class="contact-col-form">
          <form
            id="contact-message-form"
            class="contact-form"
            action="index.php#contact"
            method="POST"
            data-ajax-endpoint="api/send-message.php"
            aria-labelledby="form-heading"
            novalidate
          >
            <div class="contact-form-head">
              <h3 id="form-heading" class="contact-form-title">Kirim Pesan</h3>
            </div>

            <input type="hidden" name="csrf_token" value="<?= e($tokenValue) ?>">

            <div class="hp-field" aria-hidden="true">
              <label for="website_url">Website</label>
              <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
            </div>

            <div class="contact-form-fields">
              <div class="field-group">
                <label for="contact-email">Gmail / Email <span aria-hidden="true">*</span></label>
                <input
                  type="email"
                  id="contact-email"
                  name="email"
                  value="<?= e($oldEmail) ?>"
                  placeholder="nama@gmail.com"
                  autocomplete="email"
                  autocorrect="off"
                  autocapitalize="none"
                  spellcheck="false"
                  enterkeyhint="next"
                  aria-describedby="email-error"
                  required
                >
                <span id="email-error" class="field-error" aria-live="polite"></span>
              </div>

              <div class="field-group">
                <label for="contact-message">Pesan <span aria-hidden="true">*</span></label>
                <textarea
                  id="contact-message"
                  name="message"
                  rows="2"
                  minlength="5"
                  maxlength="2000"
                  placeholder="Tulis pesan yang ingin disampaikan..."
                  enterkeyhint="send"
                  aria-describedby="message-error"
                  required
                ><?= e($oldMessage) ?></textarea>
                <span id="message-error" class="field-error" aria-live="polite"></span>
              </div>

              <div class="contact-submit-row">
                <button type="submit" id="contact-submit-btn" class="btn btn-primary contact-submit-btn">
                  <span class="btn-text">Kirim</span>
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m22 2-7 20-4-9-9-4Z"></path>
                    <path d="M22 2 11 13"></path>
                  </svg>
                </button>

                <div
                  id="form-status"
                  class="form-status<?= $formFeedback !== null ? ($formFeedback['ok'] ? ' is-success' : ' is-error') : '' ?>"
                  role="status"
                  aria-live="polite"
                >
                  <?php if ($formFeedback !== null): ?>
                    <?= e($formFeedback['message']) ?>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>

</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
