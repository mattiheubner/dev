<?php snippet('head') ?>
<?php snippet('header') ?>

<main id="main" class="wrapper flow">
  <h1>Tag: <?= esc($tag) ?></h1>
  <?php if ($articles->isEmpty()): ?>
    <p class="muted">No posts found for this tag.</p>
  <?php else: ?>
    <div class="stack">
      <?php foreach ($articles as $article): ?>
        <article class="flow">
          <h2 class="h3"><a href="<?= $article->url() ?>"><?= esc($article->title()) ?></a></h2>
          <?php snippet('article/meta', compact('article')) ?>
          <p class="muted"><?= esc($article->summary(220)) ?></p>
        </article>
        <hr class="divider">
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>

<?php snippet('footer') ?>

