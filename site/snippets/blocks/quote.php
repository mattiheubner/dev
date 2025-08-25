<?php /** @var Kirby\Content\Block $block */ ?>
<blockquote class="quote flow">
  <p><?= esc($block->text()) ?></p>
  <?php if ($block->cite()->isNotEmpty()): ?>
    <footer class="muted">— <?= esc($block->cite()) ?></footer>
  <?php endif; ?>
</blockquote>

