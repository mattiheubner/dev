<?php if ($list->pagination()->hasPages()): ?>
<nav class="pagination cluster" aria-label="Pagination">
  <?php if ($list->pagination()->hasPrevPage()): ?>
    <a class="button" href="<?= $list->pagination()->prevPageURL() ?>">← Newer</a>
  <?php endif; ?>
  <span class="muted">Page <?= $list->pagination()->page() ?> of <?= $list->pagination()->pages() ?></span>
  <?php if ($list->pagination()->hasNextPage()): ?>
    <a class="button" href="<?= $list->pagination()->nextPageURL() ?>">Older →</a>
  <?php endif; ?>
  </nav>
<?php endif; ?>

