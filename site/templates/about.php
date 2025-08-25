<?php snippet('head') ?>
<?php snippet('header') ?>

<main id="main" class="wrapper flow">
  <article class="prose flow">
    <h1><?= esc($page->title()) ?></h1>
    <?php if ($img = $page->portrait()->toFile()): ?>
      <img class="portrait" src="<?= $img->url() ?>" alt="Portrait of <?= site_name() ?>" loading="lazy">
    <?php endif; ?>
    <?= $page->text()->kt() ?>
  </article>
</main>

<?php snippet('footer') ?>

