<form role="search" class="search-form cluster" action="<?= page('search')?->url() ?? url('search') ?>" method="get" data-enhance="filter">
  <label for="q" class="visually-hidden">Search</label>
  <input id="q" name="q" type="search" placeholder="Search articles, books, now…" value="<?= esc($query ?? '') ?>" autocomplete="off">
  <button class="button" type="submit">Search</button>
</form>

