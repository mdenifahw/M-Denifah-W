<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
$project = $slug !== '' ? find_project_by_slug($slug) : null;

if ($project === null) {
    http_response_code(404);
}

$pageTitle = $project ? $project['name'] . ' — Portofolio' : 'Project Tidak Ditemukan';
$activePage = 'portofolio';
$isSinglePage = false;

require __DIR__ . '/includes/header.php';
?>

<main id="main-content" class="page-main project-detail-main">
  <section class="section-band">
    <div class="container">
      <?php
        $backHref = $project !== null && !empty($project['categoryKey'])
            ? 'category.php?cat=' . rawurlencode((string) $project['categoryKey'])
            : 'index.php#portofolio';
        $backLabel = $project !== null && !empty($project['categoryTitle'])
            ? 'Kembali ke ' . (string) $project['categoryTitle']
            : 'Kembali ke Portofolio';
      ?>
      <div class="breadcrumb-row">
        <a href="<?= e($backHref) ?>" class="back-link">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m12 19-7-7 7-7"></path>
            <path d="M19 12H5"></path>
          </svg>
          <span><?= e($backLabel) ?></span>
        </a>
      </div>

      <?php if ($project === null): ?>
        <article class="surface-card not-found-card">
          <h1>Project tidak ditemukan</h1>
          <p>Halaman project yang kamu buka tidak tersedia. Silakan kembali ke daftar portofolio.</p>
          <a href="index.php#portofolio" class="btn btn-primary">Lihat Semua Project</a>
        </article>

      <?php elseif (($project['kind'] ?? '') === 'design'): ?>
        <!-- Tampilan Khusus Project Design: fokus menampilkan hasil desain -->
        <article class="surface-card project-showcase project-showcase--design">
          <header class="design-showcase-head">
            <div>
              <span class="type-badge"><?= e((string) $project['type']) ?></span>
              <h1 class="project-detail-title"><?= e((string) $project['name']) ?></h1>
              <p class="project-detail-desc"><?= e((string) $project['summary']) ?></p>
            </div>
          </header>

          <?php
            $galleryVariant = 'design';
            require __DIR__ . '/includes/gallery.php';
          ?>
        </article>

      <?php else: ?>
        <!-- Tampilan Project Software (Mobile / Campuran) & Hardware -->
        <?php
          $websiteUrl = trim((string) ($project['website'] ?? ''));
          $youtubeUrl = trim((string) ($project['youtube'] ?? ''));
          $isExternalWeb = $websiteUrl !== '' && (bool) preg_match('#^https?://#i', $websiteUrl);
        ?>
        <article class="surface-card project-showcase">
          <div class="project-showcase-grid">
            <!-- Kolom Kiri: Penjelasan Project & Tombol Aksi -->
            <div class="project-info-col">
              <div class="project-badges">
                <span class="category-label"><?= e((string) $project['categoryTitle']) ?></span>
                <span class="type-badge"><?= e((string) $project['type']) ?></span>
              </div>

              <h1 class="project-detail-title"><?= e((string) $project['name']) ?></h1>
              <p class="project-detail-lead"><?= e((string) $project['function']) ?></p>

              <dl class="project-spec-list">
                <div class="spec-item">
                  <dt>Kategori</dt>
                  <dd><?= e((string) $project['categorySubtitle']) ?></dd>
                </div>
                <div class="spec-item">
                  <dt>Jenis</dt>
                  <dd><?= e((string) $project['type']) ?></dd>
                </div>
                <div class="spec-item">
                  <dt>Tools</dt>
                  <dd><?= e((string) $project['tools']) ?></dd>
                </div>
              </dl>

              <div class="project-body">
                <h2>Gambaran Project</h2>
                <p><?= e((string) $project['summary']) ?></p>

                <?php if (!empty($project['highlights'])): ?>
                  <h3>Poin Utama</h3>
                  <ul class="highlight-list">
                    <?php foreach ($project['highlights'] as $item): ?>
                      <li><?= e((string) $item) ?></li>
                    <?php endforeach; ?>
                  </ul>
                <?php endif; ?>
              </div>

              <div class="project-cta-row">
                <?php if ($websiteUrl !== ''): ?>
                  <a
                    href="<?= e($websiteUrl) ?>"
                    class="btn btn-primary"
                    <?= $isExternalWeb ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                  >
                    <span>Buka Website <?= e((string) $project['name']) ?></span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <path d="M7 17 17 7"></path>
                      <path d="M7 7h10v10"></path>
                    </svg>
                  </a>
                <?php endif; ?>

                <?php if (!empty($project['download'])): ?>
                  <a
                    href="<?= e(asset_url((string) $project['download']['file'])) ?>"
                    download
                    class="btn btn-primary"
                  >
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                      <polyline points="7 10 12 15 17 10"></polyline>
                      <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                    <span><?= e((string) $project['download']['label']) ?></span>
                  </a>
                <?php endif; ?>

                <?php if (($project['kind'] ?? '') === 'hardware'): ?>
                  <a
                    href="<?= e($youtubeUrl !== '' ? $youtubeUrl : 'https://www.youtube.com/') ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn btn-youtube"
                  >
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                      <path d="M23.5 6.2a3.02 3.02 0 0 0-2.12-2.14C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.38.56A3.02 3.02 0 0 0 .5 6.2 31.6 31.6 0 0 0 0 12a31.6 31.6 0 0 0 .5 5.8 3.02 3.02 0 0 0 2.12 2.14c1.88.56 9.38.56 9.38.56s7.5 0 9.38-.56a3.02 3.02 0 0 0 2.12-2.14A31.6 31.6 0 0 0 24 12a31.6 31.6 0 0 0-.5-5.8ZM9.6 15.6V8.4l6.27 3.6-6.27 3.6Z"></path>
                    </svg>
                    <span>Lihat Video di YouTube</span>
                  </a>
                <?php endif; ?>

                <a href="index.php#contact" class="btn btn-ghost">Tanya Tentang Project Ini</a>
              </div>

              <?php if (!empty($project['download']['note'])): ?>
                <p class="download-note"><?= e((string) $project['download']['note']) ?></p>
              <?php endif; ?>
            </div>

            <!-- Kolom Kanan: Galeri Foto Aplikasi / Hardware (dengan tombol kiri & kanan + kotak kosong) -->
            <div class="project-media-col">
              <?php
                $galleryVariant = 'standard';
                require __DIR__ . '/includes/gallery.php';
              ?>
            </div>
          </div>
        </article>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
