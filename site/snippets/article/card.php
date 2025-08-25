<?php /** @var Kirby\Cms\Page $article */ ?>
<article class="card stack">
  <a class="card-media" href="<?= $article->url() ?>">
    <?php if ($img = hero_image($article)): ?>
      <img src="<?= $img->url() ?>" alt="" loading="lazy">
    <?php endif; ?>
  </a>
  <div class="card-content flow">
    <h3 class="h4"><a href="<?= $article->url() ?>"><?= esc($article->title()) ?></a></h3>
    <?php snippet('article/meta', ['article' => $article]) ?>
    <p class="muted"><?= esc($article->summary()) ?></p>
  </div>
</article>

