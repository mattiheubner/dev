<?php snippet('head') ?>
<?php snippet('header') ?>

<main id="main" class="wrapper flow">
  <article class="prose flow">
    <header class="flow">
      <h1><?= esc($page->title()) ?></h1>
      <?php if ($page->subtitle()->isNotEmpty()): ?>
        <p class="h4 muted"><?= esc($page->subtitle()) ?></p>
      <?php endif; ?>
      <?php snippet('article/meta', ['article' => $page]) ?>
      <?php if ($img = hero_image($page)): ?>
        <figure>
          <img src="<?= $img->url() ?>" alt="" loading="lazy">
        </figure>
      <?php endif; ?>
    </header>

    <?php if ($page->body()->isNotEmpty()): ?>
      <?= $page->body()->toBlocks()->render() ?>
    <?php else: ?>
      <?= $page->text()->kt() ?>
    <?php endif; ?>
  </article>

  <nav class="micro" aria-label="Article actions">
    <a href="<?= page('writing')?->url() ?>">← Back to Writing</a>
  </nav>
</main>

<?php snippet('footer') ?>
