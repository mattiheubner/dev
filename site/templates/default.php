<?php snippet('head') ?>
<?php snippet('header') ?>

<main id="main" class="wrapper flow" tabindex="-1">
  <?php snippet('breadcrumbs') ?>
  <article class="flow">
    <h1><?= esc($page->title()) ?></h1>
    <?php if ($page->text()->isNotEmpty()): ?>
      <div class="prose flow">
        <?= $page->text()->kt() ?>
      </div>
    <?php endif; ?>
  </article>
</main>

<?php snippet('footer') ?>

