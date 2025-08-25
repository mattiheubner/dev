<?php /** @var Kirby\Cms\Page $article */ ?>
<p class="meta muted cluster">
  <?php if ($date = $article->publishedDate()): ?>
    <time datetime="<?= iso_date($date) ?>"><?= fmt_date($date) ?></time>
  <?php endif; ?>
  <span aria-hidden="true">•</span>
  <span><?= $article->readingTime() ?> min read</span>
  <?php if ($tags = array_filter($article->tags()->split(','))): ?>
    <span aria-hidden="true">•</span>
    <span>
      <?php foreach ($tags as $i => $t): ?>
        <?php if ($i): ?>, <?php endif; ?>
        <a class="tag" href="<?= tag_url($t) ?>"><?= esc($t) ?></a>
      <?php endforeach; ?>
    </span>
  <?php endif; ?>
</p>

