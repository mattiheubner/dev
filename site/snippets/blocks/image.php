<?php /** @var Kirby\Content\Block $block */ ?>
<?php if ($img = $block->image()->toFile()): ?>
  <figure class="figure">
    <img src="<?= $img->url() ?>" alt="<?= esc($block->alt()) ?>" loading="lazy">
    <?php if ($block->caption()->isNotEmpty()): ?>
      <figcaption class="muted"><?= esc($block->caption()) ?></figcaption>
    <?php endif; ?>
  </figure>
<?php endif; ?>

