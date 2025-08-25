<?php snippet('head') ?>
<?php snippet('header') ?>

<main id="main" class="wrapper flow">
  <article class="prose flow">
    <h1><?= esc($page->title()) ?></h1>
    <p class="muted">Last updated <?= fmt_date($lastUpdated) ?></p>
    <?= $page->text()->isNotEmpty() ? $page->text()->kt() : ($page->body()->isNotEmpty() ? $page->body()->toBlocks()->render() : '') ?>
  </article>
</main>

<?php snippet('footer') ?>

