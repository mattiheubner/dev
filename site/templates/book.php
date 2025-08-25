<?php snippet('head') ?>
<?php snippet('header') ?>

<main id="main" class="wrapper flow">
  <article class="flow">
    <header class="stack">
      <h1><?= esc($page->title()) ?></h1>
      <p class="muted">by <?= esc($page->author()) ?></p>
      <?php if ($img = $page->cover()->toFile()): ?>
        <img class="book-hero" src="<?= $img->url() ?>" alt="Cover: <?= esc($page->title()) ?>" loading="lazy">
      <?php endif; ?>
      <p class="cluster">
        <span class="badge status-<?= esc($page->status()) ?>"><?= esc(ucfirst($page->status()->value())) ?></span>
        <?php if ($page->progress()->toInt()): ?>
          <span><?= $page->progress()->toInt() ?>%</span>
        <?php endif; ?>
        <?php if ($page->rating()->isNotEmpty()): ?>
          <span>Rating: <?= esc($page->rating()) ?>/5</span>
        <?php endif; ?>
      </p>
    </header>

    <?php if ($page->notes()->isNotEmpty()): ?>
      <section class="flow">
        <h2>Notes</h2>
        <div class="prose flow">
          <?= $page->notes()->toBlocks()->render() ?>
        </div>
      </section>
    <?php endif; ?>

    <?php if ($quotes->isNotEmpty()): ?>
      <section class="flow">
        <h2>Quotes</h2>
        <ul class="stack">
          <?php foreach ($quotes as $q): ?>
            <li>
              <blockquote class="quote">
                <p><?= esc($q->quote()) ?></p>
                <?php if ($q->page()->isNotEmpty()): ?>
                  <footer class="muted">p. <?= esc($q->page()) ?></footer>
                <?php endif; ?>
              </blockquote>
            </li>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php endif; ?>
  </article>
</main>

<?php snippet('footer') ?>

