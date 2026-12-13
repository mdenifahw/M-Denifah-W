<?php
declare(strict_types=1);

/**
 * Komponen galeri foto project dengan tombol panah kiri & kanan + slot kotak kosong.
 * Variabel yang digunakan:
 * - $project (array)
 * - $galleryVariant (string, opsional): 'standard' | 'design'
 */
$galleryVariant = $galleryVariant ?? 'standard';
$rawGallery = (array) ($project['gallery'] ?? []);
$photos = array_values(array_filter(
    $rawGallery,
    static fn ($item) => is_array($item) && !empty($item['src'])
));

$minSlots = max(1, (int) ($project['gallerySlots'] ?? 1));
$totalSlides = max(count($photos), $minSlots);
$galleryId = 'gallery-track-' . preg_replace('/[^a-z0-9-]/', '', (string) ($project['slug'] ?? 'item'));
$hasMultiple = $totalSlides > 1;
?>
<div
  class="project-gallery project-gallery--<?= e($galleryVariant) ?>"
  data-gallery
  role="region"
  aria-roledescription="carousel"
  aria-label="Galeri tampilan <?= e((string) $project['name']) ?>"
>
  <div class="gallery-stage">
    <?php if ($hasMultiple): ?>
      <button
        type="button"
        class="gallery-btn gallery-btn--prev"
        data-gallery-dir="prev"
        aria-controls="<?= e($galleryId) ?>"
        aria-label="Gambar sebelumnya"
      >
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="m15 18-6-6 6-6"></path>
        </svg>
      </button>
    <?php endif; ?>

    <div
      id="<?= e($galleryId) ?>"
      class="gallery-track"
      tabindex="0"
      role="group"
      aria-label="Slide gambar"
    >
      <?php for ($i = 0; $i < $totalSlides; $i++): ?>
        <?php $photo = $photos[$i] ?? null; ?>
        <figure
          class="gallery-slide<?= $photo === null ? ' is-placeholder' : '' ?>"
          role="group"
          aria-roledescription="slide"
          aria-label="Gambar <?= $i + 1 ?> dari <?= $totalSlides ?>"
        >
          <?php if ($photo !== null): ?>
            <div class="gallery-img-frame">
              <img
                src="<?= e(asset_url((string) $photo['src'])) ?>"
                alt="<?= e((string) ($photo['caption'] ?? $project['name'])) ?>"
                loading="<?= $i === 0 ? 'eager' : 'lazy' ?>"
                class="gallery-img"
              >
            </div>
            <?php if (!empty($photo['caption'])): ?>
              <figcaption class="gallery-caption"><?= e((string) $photo['caption']) ?></figcaption>
            <?php endif; ?>
          <?php else: ?>
            <div class="photo-empty-slot">
              <div class="photo-empty-inner">
                <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <rect x="3" y="3" width="18" height="18" rx="2.5"></rect>
                  <circle cx="8.5" cy="8.5" r="1.5"></circle>
                  <path d="m21 15-5-5L5 21"></path>
                </svg>
                <strong class="photo-empty-title">Slot Foto <?= $i + 1 ?></strong>
                <span class="photo-empty-hint">
                  Tambahkan gambar di <code>includes/data.php</code> pada bagian <code>gallery</code> project <?= e((string) $project['name']) ?>
                </span>
              </div>
            </div>
          <?php endif; ?>
        </figure>
      <?php endfor; ?>
    </div>

    <?php if ($hasMultiple): ?>
      <button
        type="button"
        class="gallery-btn gallery-btn--next"
        data-gallery-dir="next"
        aria-controls="<?= e($galleryId) ?>"
        aria-label="Gambar berikutnya"
      >
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="m9 18 6-6-6-6"></path>
        </svg>
      </button>
    <?php endif; ?>
  </div>

  <?php if ($hasMultiple): ?>
    <div class="gallery-bar">
      <span class="gallery-counter" aria-hidden="true">
        Slide <strong data-gallery-current>1</strong> dari <?= $totalSlides ?>
      </span>
      <div class="gallery-dots" role="group" aria-label="Pilih slide gambar">
        <?php for ($i = 0; $i < $totalSlides; $i++): ?>
          <button
            type="button"
            class="gallery-dot"
            data-gallery-index="<?= $i ?>"
            aria-label="Lihat gambar <?= $i + 1 ?>"
            <?= $i === 0 ? 'aria-current="true"' : '' ?>
          ></button>
        <?php endfor; ?>
      </div>
    </div>
    <p class="visually-hidden" role="status" aria-live="polite" data-gallery-status></p>
  <?php endif; ?>
</div>
