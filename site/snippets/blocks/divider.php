<?php /** @var Kirby\Content\Block $block */ ?>
<?php if ($block->style()->or('line')->value() === 'space'): ?>
  <div class="divider-space" aria-hidden="true"></div>
<?php else: ?>
  <hr class="divider" aria-hidden="true">
<?php endif; ?>

