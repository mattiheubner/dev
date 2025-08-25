<?php
header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <?php foreach ($pages as $p): ?>
    <url>
      <loc><?= esc($p->url()) ?></loc>
      <?php if ($p->modified()): ?>
        <lastmod><?= date('c', $p->modified()) ?></lastmod>
      <?php endif; ?>
      <changefreq>weekly</changefreq>
      <priority><?= $p->isHomePage() ? '1.0' : '0.5' ?></priority>
    </url>
  <?php endforeach; ?>
  <!-- static utility routes -->
  <url>
    <loc><?= url('feed') ?></loc>
  </url>
  <url>
    <loc><?= url('feed.json') ?></loc>
  </url>
  <url>
    <loc><?= url('tags') ?></loc>
  </url>
</urlset>

