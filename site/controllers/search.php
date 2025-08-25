<?php

return function () {
  $q = trim((string) get('q'));
  $results = [];
  $sources = site()->index()->listed()->filter(function ($p) {
    return in_array($p->intendedTemplate()->name(), ['article', 'book', 'now'], true);
  });

  if ($q !== '') {
    $needle = mb_strtolower($q);
    foreach ($sources as $p) {
      $hay = mb_strtolower(
        $p->title()->value() . ' ' .
        ($p->text()->isNotEmpty() ? $p->text()->value() : '') . ' ' .
        (method_exists($p, 'body') && $p->body()->isNotEmpty() ? strip_tags($p->body()->toBlocks()->toHtml()) : '') . ' ' .
        ($p->notes()->isNotEmpty() ? strip_tags($p->notes()->toBlocks()->toHtml()) : '')
      );
      if (mb_strpos($hay, $needle) !== false) {
        $results[] = $p;
      }
    }
  }

  return [
    'query' => $q,
    'results' => $results,
  ];
};

