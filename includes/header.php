<?php
declare(strict_types=1);

$pageTitle = $pageTitle ?? SITE_NAME;
$activePage = $activePage ?? 'home';
$isSinglePage = $isSinglePage ?? true;
$bodyClass = $bodyClass ?? '';
$brandHref = $isSinglePage ? '#home' : 'index.php#home';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="description" content="Website portfolio pribadi <?= e(SITE_FULL_NAME) ?> — <?= e(SITE_ROLE) ?>. Menampilkan Portofolio, Skills, Experience, dan Contact.">
  <meta name="theme-color" content="#013066">
  <title><?= e($pageTitle) ?> — <?= e(SITE_NAME) ?></title>
  <link rel="icon" type="image/png" href="<?= e(asset_url('images/1.3 Logo Pribadi.png')) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600&family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(versioned_asset('assets/css/style.css')) ?>">
</head>
<body class="<?= e(trim('page-' . $activePage . ' ' . $bodyClass)) ?>">
  <a class="skip-link" href="#main-content">Lewati ke konten utama</a>

  <header class="site-header" id="site-header">
    <div class="header-inner">
      <a class="site-brand" href="<?= e($brandHref) ?>" aria-label="<?= e(SITE_FULL_NAME) ?> — Kembali ke atas">
        <span class="brand-logo-wrap">
          <img
            src="<?= e(asset_url('images/1.3 Logo Pribadi.png')) ?>"
            alt="Logo <?= e(SITE_NAME) ?>"
            class="brand-logo"
            width="40"
            height="40"
          >
        </span>
        <span class="brand-text">
          <span class="brand-name"><?= e(SITE_NAME) ?></span>
          <span class="brand-sub">Sistem Komputer</span>
        </span>
      </a>

      <nav class="site-nav" aria-label="Navigasi Utama">
        <button
          class="menu-button"
          type="button"
          popovertarget="site-menu"
          popovertargetaction="toggle"
          aria-controls="site-menu"
        >
          <svg class="menu-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <line x1="3" y1="12" x2="21" y2="12"></line>
            <line x1="3" y1="18" x2="21" y2="18"></line>
          </svg>
          <span>Menu</span>
        </button>

        <ul id="site-menu" class="site-menu" popover="auto">
          <?php foreach (NAV_ITEMS as $item): ?>
            <?php
              $isCurrent = ($activePage === $item['id']);
              $href = $isSinglePage ? $item['href'] : 'index.php' . $item['href'];
            ?>
            <li>
              <a
                href="<?= e($href) ?>"
                class="nav-link<?= $isCurrent ? ' is-active' : '' ?>"
                data-nav-section="<?= e($item['id']) ?>"
                <?= $isCurrent ? 'aria-current="location"' : '' ?>
              >
                <span class="nav-label"><?= e($item['label']) ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>
    </div>
  </header>
