<?php
header('Content-Type: application/rss+xml; charset=utf-8');
$site = site();
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<rss version="2.0">
  <channel>
    <title><?= esc(site_name()) ?></title>
    <link><?= esc($site->url()) ?></link>
    <description><?= esc($site->description()) ?></description>
    <language>en</language>
    <?php foreach ($items as $item): ?>
      <item>
        <title><?= esc($item->title()) ?></title>
        <link><?= esc($item->url()) ?></link>
        <guid><?= esc($item->url()) ?></guid>
        <?php if ($pub = $item->published_at()->value()): ?>
          <pubDate><?= date('r', strtotime($pub)) ?></pubDate>
        <?php endif; ?>
        <description><?= esc($item->summary(240)) ?></description>
        <?php if ($img = hero_image($item)): ?>
          <enclosure url="<?= esc($img->url()) ?>" type="<?= esc($img->mime()) ?>" />
        <?php endif; ?>
      </item>
    <?php endforeach; ?>
  </channel>
</rss>

