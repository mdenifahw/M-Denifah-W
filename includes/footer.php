<?php
declare(strict_types=1);

$hideStandardFooter = $hideStandardFooter ?? false;
$isSinglePage = $isSinglePage ?? true;
$prefix = $isSinglePage ? '' : 'index.php';
?>
  <?php if (!$hideStandardFooter): ?>
  <footer class="site-footer">
    <div class="container footer-inner">
      <div class="footer-brand">
        <img
          src="<?= e(asset_url('images/1.3 Logo Pribadi.png')) ?>"
          alt=""
          class="footer-logo"
          width="26"
          height="26"
          aria-hidden="true"
        >
        <span><?= e(SITE_COPYRIGHT) ?></span>
      </div>
      <div class="footer-links">
        <a href="<?= e($prefix) ?>#home">Home</a>
        <a href="<?= e($prefix) ?>#portofolio">Portofolio</a>
        <a href="<?= e($prefix) ?>#skills">Skills</a>
        <a href="<?= e($prefix) ?>#experience">Experience</a>
        <a href="<?= e($prefix) ?>#contact">Contact</a>
      </div>
    </div>
  </footer>
  <?php endif; ?>

  <script src="<?= e(versioned_asset('assets/js/main.js')) ?>" defer></script>
</body>
</html>
