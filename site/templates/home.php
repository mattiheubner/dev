<?php snippet('head') ?>
<?php snippet('header') ?>

<main id="main" class="wrapper flow">
  <section class="stack">
    <h1 class="visually-hidden">Welcome</h1>
    <?php if ($page->intro()->isNotEmpty()): ?>
      <div class="prose lead"><?= $page->intro()->kt() ?></div>
    <?php endif; ?>
  </section>

  <?php if ($posts->isNotEmpty()): ?>
  <section class="flow measure">
    <h2>Latest writing</h2>
    <ul class="plain tight">
      <?php foreach ($posts as $article): ?>
        <li>
          <h3 style="margin:0 0 .25rem"><a href="<?= $article->url() ?>"><?= esc($article->title()) ?></a></h3>
          <p class="micro muted">
            <?php if ($date = $article->publishedDate()): ?>
              <time datetime="<?= iso_date($date) ?>"><?= fmt_date($date) ?></time>
              <?php if ($article->tags()->isNotEmpty()): ?> ·
                <?php foreach ($article->tags()->split(',') as $i => $t): ?>
                  <?php if ($i): ?>, <?php endif; ?><a href="<?= tag_url($t) ?>"><?= esc($t) ?></a>
                <?php endforeach; ?>
              <?php endif; ?>
            <?php endif; ?>
          </p>
          <p class="muted" style="margin:.25rem 0 0;"><?= esc($article->summary(160)) ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
    <p><a href="<?= page('writing')?->url() ?>">All writing</a></p>
  </section>
  <?php endif; ?>

  <?php if ($page->show_reading()->toBool() && $readingNow->isNotEmpty()): ?>
  <section class="flow measure">
    <h2>Reading now</h2>
    <ul class="plain tight">
      <?php foreach ($readingNow as $book): ?>
        <li>
          <strong><?= esc($book->title()) ?></strong> <span class="muted">by <?= esc($book->author()) ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
    <p><a href="<?= page('books')?->url() ?>">Visit the library</a></p>
  </section>
  <?php endif; ?>

  <section class="flow">
    <h2>Now</h2>
    <p>What I'm focused on right now. <a href="<?= url('now') ?>">Read the Now page →</a></p>
  </section>
</main>

<?php snippet('footer') ?>
