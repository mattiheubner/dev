<?php snippet('head') ?>
<?php snippet('header') ?>

<main id="main" class="wrapper flow">
  <h1><?= esc($page->title()) ?></h1>
  <?php if ($page->intro()->isNotEmpty()): ?>
    <p class="lead muted"><?= esc($page->intro()) ?></p>
  <?php endif; ?>

  <?php if (!empty($years)): ?>
  <nav class="micro muted" aria-label="Years">
    Jump to:
    <?php foreach ($years as $i => $y): ?>
      <a href="#year-<?= $y ?>"><?= $y === 'to-read' ? 'To‑read' : $y ?></a><?= $i < count($years)-1 ? ' ·' : '' ?>
    <?php endforeach; ?>
  </nav>
  <?php endif; ?>

  <div class="flow measure">
    <?php foreach ($years as $y): $list = $groups[$y] ?? []; ?>
      <section>
        <h2 id="year-<?= $y ?>"><?= $y === 'to-read' ? 'To‑read' : $y ?></h2>
        <ul class="plain tight">
          <?php foreach ($list as $book): ?>
            <li>
              <strong><a href="<?= $book->url() ?>"><?= esc($book->title()) ?></a></strong>
              <span class="muted">by <?= esc($book->author()) ?></span>
              <?php if ($book->status()->isNotEmpty()): ?> · <span class="muted"><?= esc(str_replace('wishlist', 'to‑read', $book->status()->value())) ?></span><?php endif; ?>
              <?php if ($book->rating()->isNotEmpty()): ?> · <span class="muted">★ <?= esc($book->rating()) ?>/5</span><?php endif; ?>
              <?php if ($book->notes()->isNotEmpty()): ?>
                <div class="micro muted" style="margin-top:.25rem;"> <?= esc(strip_tags($book->notes()->toBlocks()->toHtml())) ?> </div>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php endforeach; ?>
  </div>
</main>

<?php snippet('footer') ?>
