<?php

return function () {
  // Include both listed and unlisted books so everything shows in the library
  $books = page()->children();

  // Determine year: prefer finish_date, then start_date; otherwise bucket under "To‑read"
  $groups = [];
  foreach ($books as $b) {
    $year = null;
    if ($b->finish_date()->isNotEmpty()) {
      $year = substr($b->finish_date()->toDate('Y-m-d'), 0, 4);
    } elseif ($b->start_date()->isNotEmpty()) {
      $year = substr($b->start_date()->toDate('Y-m-d'), 0, 4);
    }
    if ($year === null) {
      $year = 'to-read';
    }
    $groups[$year] = $groups[$year] ?? [];
    $groups[$year][] = $b;
  }

  // Sort years desc, ensure 'to-read' at end
  $years = array_keys($groups);
  usort($years, function ($a, $b) {
    if ($a === 'to-read') return 1;
    if ($b === 'to-read') return -1;
    return (int) $b <=> (int) $a;
  });

  // Sort each group alphabetically by title
  foreach ($groups as $y => $list) {
    usort($list, fn($a, $b) => strcasecmp($a->title()->value(), $b->title()->value()));
    $groups[$y] = $list;
  }

  return [
    'groups' => $groups,
    'years' => $years,
  ];
};
