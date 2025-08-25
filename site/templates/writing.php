<?php snippet('head') ?>
<?php snippet('header') ?>

<main id="main" class="wrapper flow">
  <h1><?= esc($page->title()->or('Writing')) ?></h1>
  <?php if ($page->hero()->isNotEmpty()): ?>
    <p class="muted"><?= esc($page->hero()) ?></p>
  <?php endif; ?>

  <?php if (!empty($years)): ?>
  <p class="muted micro">
    Archive:
    <?php foreach ($years as $y): ?>
      <a href="<?= $page->url() . '?year=' . $y ?>"<?= $activeYear === $y ? ' aria-current="page"' : '' ?>><?= $y ?></a><?= $y !== end($years) ? ' ·' : '' ?>
    <?php endforeach; ?>
  </p>
  <?php endif; ?>

  <div class="flow measure">
    <?php foreach ($articles as $article): ?>
      <article>
        <h2 class="h3" style="margin:0 0 .25rem"><a href="<?= $article->url() ?>"><?= esc($article->title()) ?></a></h2>
        <p class="micro muted" style="margin:0 0 .25rem">
          <?php if ($date = $article->publishedDate()): ?>
            <time datetime="<?= iso_date($date) ?>"><?= fmt_date($date) ?></time>
          <?php endif; ?>
          <?php if ($article->tags()->isNotEmpty()): ?> ·
            <?php foreach ($article->tags()->split(',') as $i => $t): ?>
              <?php if ($i): ?>, <?php endif; ?><a href="<?= tag_url($t) ?>"><?= esc($t) ?></a>
            <?php endforeach; ?>
          <?php endif; ?>
        </p>
        <p class="muted" style="margin:0;"><?= esc($article->summary(200)) ?></p>
      </article>
    <?php endforeach; ?>
  </div>

  <?php $list = $articles; snippet('pagination', compact('list')) ?>
</main>

<?php snippet('footer') ?>

