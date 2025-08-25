<?php
$all = [];
$writing = page('writing');
$articles = $writing ? $writing->children()->listed() : pages()->filterBy('intendedTemplate', 'article');
foreach ($articles as $a) {
  foreach ($a->tags()->split(',') as $t) {
    $s = tag_slug($t);
    $all[$s] = ($all[$s] ?? ['name' => trim($t), 'slug' => $s, 'count' => 0]);
    $all[$s]['count']++;
  }
}
usort($all, fn($a,$b) => strcasecmp($a['name'], $b['name']));
?>
<ul class="tag-list cluster">
  <?php foreach ($all as $tag): ?>
    <li><a class="tag" href="<?= tag_url($tag['name']) ?>"><?= esc($tag['name']) ?> <span class="muted"><?= $tag['count'] ?></span></a></li>
  <?php endforeach; ?>
</ul>
