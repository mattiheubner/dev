<?php snippet('head') ?>
<?php snippet('header') ?>

<main id="main" class="wrapper flow">
  <h1>Search</h1>
  <?php snippet('search/form', ['query' => $query]) ?>

  <?php if ($query): ?>
    <p class="muted">Results for “<?= esc($query) ?>” (<?= count($results) ?>)</p>
  <?php endif; ?>

  <ul class="plain tight" id="search-results">
    <?php foreach ($results as $p): ?>
      <li data-filter-text="<?= esc(mb_strtolower($p->title() . ' ' . page_summary($p)), 'attr') ?>">
        <h2 class="h3" style="margin:0 0 .25rem"><a href="<?= $p->url() ?>"><?= esc($p->title()) ?></a></h2>
        <p class="muted" style="margin:0;">
          <?= esc(page_summary($p)) ?>
        </p>
      </li>
    <?php endforeach; ?>
  </ul>
</main>

<?php snippet('footer') ?>
