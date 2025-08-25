<?php $trail = page_breadcrumbs($page); if (count($trail) > 1): ?>
<nav class="breadcrumbs" aria-label="Breadcrumbs">
  <?php foreach ($trail as $i => $p): ?>
    <?php if ($i > 0): ?><span aria-hidden="true">/</span><?php endif; ?>
    <?php if ($p->isActive()): ?>
      <span aria-current="page"><?= esc($p->title()) ?></span>
    <?php else: ?>
      <a href="<?= $p->url() ?>"><?= esc($p->title()) ?></a>
    <?php endif; ?>
  <?php endforeach; ?>
</nav>
<?php endif; ?>

