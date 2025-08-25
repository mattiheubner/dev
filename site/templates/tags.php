<?php snippet('head') ?>
<?php snippet('header') ?>

<main id="main" class="wrapper flow">
  <h1>Tags</h1>
  <?php if (!empty($tags)): ?>
    <ul class="tag-list cluster">
      <?php foreach ($tags as $t): ?>
        <li><a class="tag" href="<?= tag_url($t['name']) ?>"><?= esc($t['name']) ?> <span class="muted"><?= $t['count'] ?></span></a></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</main>

<?php snippet('footer') ?>

