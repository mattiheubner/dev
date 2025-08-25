<?php $nav = [
  ['slug' => 'writing', 'label' => 'Writing'],
  ['slug' => 'books', 'label' => 'Library'],
  ['slug' => 'now', 'label' => 'Now'],
  ['slug' => 'about', 'label' => 'About'],
];
$order = site()->navOrder()->toStructure();
if ($order->isNotEmpty()) {
  $nav = [];
  foreach ($order as $row) {
    $nav[] = ['slug' => $row->slug()->value(), 'label' => $row->label()->value()];
  }
}
?>
<header class="site-header wrapper">
  <a class="brand" href="/"><?= site_name() ?></a>
  <nav class="nav" aria-label="Primary">
    <?php foreach ($nav as $item): $href = '/' . ltrim($item['slug'], '/'); if ($item['slug'] === 'writing') { $href = '/'; } ?>
      <a href="<?= $href ?>" <?= $page->url() === url($href) ? 'aria-current="page"' : '' ?>><?= esc($item['label']) ?></a>
    <?php endforeach; ?>
  </nav>
</header>
