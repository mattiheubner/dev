<?php

return function () {
  $perPage = page()->per_page()->or(option('blogPerPage', 10))->toInt();
  $year = get('year');
  $tag = get('tag');

  // Include both listed and unlisted children so content files added manually appear
  $list = page()->children();
  if ($year) {
    $list = $list->filter(function ($p) use ($year) {
      $d = $p->published_at()->or($p->date()->toDate('Y-m-d'))->value();
      return $d && substr($d, 0, 4) === $year;
    });
  }
  if ($tag) {
    $slug = tag_slug($tag);
    $list = $list->filter(function ($p) use ($slug) {
      return in_array($slug, array_map('tag_slug', $p->tags()->split(',')), true);
    });
  }

  $articles = $list->sortBy('published_at', 'desc')->paginate($perPage);

  // Build archive years
  $years = [];
  foreach (page()->children()->listed() as $p) {
    $d = $p->published_at()->or($p->date()->toDate('Y-m-d'))->value();
    if ($d) { $years[substr($d, 0, 4)] = true; }
  }
  krsort($years);
  $years = array_keys($years);

  return [
    'articles' => $articles,
    'years' => $years,
    'activeYear' => $year,
    'activeTag' => $tag,
  ];
};
