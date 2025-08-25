<?php /** @var Kirby\Cms\Page $book */ ?>
<article class="book-card stack">
  <a class="book-cover" href="<?= $book->url() ?>">
    <?php if ($img = $book->cover()->toFile()): ?>
      <img src="<?= $img->url() ?>" alt="Cover: <?= esc($book->title()) ?>" loading="lazy">
    <?php else: ?>
      <div class="cover-placeholder" aria-hidden="true"></div>
    <?php endif; ?>
    <span class="status badge status-<?= esc($book->status()->value()) ?>"><?= esc(ucfirst($book->status()->value())) ?></span>
  </a>
  <div class="flow">
    <h3 class="h5"><a href="<?= $book->url() ?>"><?= esc($book->title()) ?></a></h3>
    <p class="muted">by <?= esc($book->author()) ?></p>
  </div>
</article>

