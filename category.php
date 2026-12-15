<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/data.php';

$catKey = trim((string) ($_GET['cat'] ?? ''));
$category = $catKey !== '' ? find_category_by_key($catKey) : null;

if ($category === null) {
    http_response_code(404);
}

$pageTitle = $category ? $category['title'] . ' — Portofolio' : 'Kategori Tidak Ditemukan';
$activePage = 'portofolio';
$isSinglePage = false;

require __DIR__ . '/includes/header.php';
?>

<main id="main-content" class="page-main category-detail-main">
  <section class="section-band">
    <div class="container">
      <!-- Baris Navigasi Kembali & Pindah Kategori Cepat -->
      <div class="category-topbar">
        <a href="index.php#portofolio" class="back-link">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m12 19-7-7 7-7"></path>
            <path d="M19 12H5"></path>
          </svg>
          <span>Kembali ke Portofolio</span>
        </a>

        <nav class="category-switcher" aria-label="Pindah Kategori Portofolio">
          <?php foreach (PORTFOLIO_CATEGORIES as $key => $catItem): ?>
            <?php $isActiveCat = ($catKey === $key); ?>
            <a
              href="category.php?cat=<?= e(rawurlencode($key)) ?>"
              class="cat-switch-pill<?= $isActiveCat ? ' is-active' : '' ?>"
              <?= $isActiveCat ? 'aria-current="page"' : '' ?>
            >
              <?= e($catItem['title']) ?>
            </a>
          <?php endforeach; ?>
        </nav>
      </div>

      <?php if ($category === null): ?>
        <article class="surface-card not-found-card">
          <h1>Kategori tidak ditemukan</h1>
          <p>Halaman kategori portofolio yang kamu pilih tidak tersedia.</p>
          <a href="index.php#portofolio" class="btn btn-primary">Kembali ke Portofolio</a>
        </article>
      <?php else: ?>
        <!-- Bagian Atas: Banner GIF Interaktif -->
        <header class="surface-card category-gif-hero">
          <div class="category-hero-copy">
            <span class="category-label">Divisi Portofolio</span>
            <h1 class="category-hero-title"><?= e((string) $category['title']) ?></h1>
            <p class="category-hero-sub"><?= e((string) $category['subtitle']) ?></p>
            <p class="category-hero-desc"><?= e((string) $category['description']) ?></p>
            <div class="category-hero-meta">
              <span class="meta-chip"><?= count($category['projects']) ?> Project Terdaftar</span>
            </div>
          </div>

          <div class="category-gif-frame">
            <img
              src="<?= e(asset_url((string) $category['gif'])) ?>"
              alt="Animasi ilustrasi <?= e((string) $category['title']) ?>"
              class="category-gif-img"
            >
          </div>
        </header>

        <!-- Bagian Bawah: Tabel Daftar Project -->
        <?php $projects = (array) $category['projects']; ?>
        <section class="surface-card table-card category-table-section" aria-labelledby="cat-table-heading">
          <header class="card-header">
            <div>
              <h2 id="cat-table-heading" class="card-title">Daftar Project — <?= e((string) $category['title']) ?></h2>
              <p class="card-subtitle"><?= e((string) $category['subtitle']) ?></p>
            </div>
          </header>

          <div
            class="table-wrapper<?= count($projects) > 5 ? ' is-scrollable is-scrollable-tall' : '' ?>"
            tabindex="0"
            role="region"
            aria-labelledby="cat-table-heading"
          >
            <table class="data-table portfolio-table">
              <caption class="visually-hidden">Tabel daftar project <?= e((string) $category['title']) ?></caption>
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
                <?php foreach ($projects as $project): ?>
                  <?php $action = resolve_portfolio_action($project); ?>
                  <tr>
                    <th scope="row" class="cell-primary">
                      <span class="project-name"><?= e((string) $project['name']) ?></span>
                    </th>
                    <td data-label="Jenis">
                      <span class="type-badge"><?= e((string) $project['type']) ?></span>
                    </td>
                    <td data-label="Tools">
                      <span class="tools-text"><?= e((string) $project['tools']) ?></span>
                    </td>
                    <td data-label="Fungsi" class="cell-desc">
                      <?= e((string) $project['function']) ?>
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
      <?php endif; ?>
    </div>
  </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
