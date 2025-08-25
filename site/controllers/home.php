<?php

return function () {
  $blog = page('blog');
  $mode = page()->featured_mode()->or('auto')->value();
  $posts = new Kirby\Cms\Pages([]);

  if ($mode === 'manual' && page()->featured_posts()->isNotEmpty()) {
    $posts = page()->featured_posts()->toPages();
  } elseif ($blog) {
    // Pull from both listed and unlisted to surface new manual content
    $posts = $blog->children()->sortBy('published_at', 'desc')->limit(3);
  }

  $readingNow = page('books') ? page('books')->children()->filterBy('status', 'reading') : pages()->not();

  return [
    'posts' => $posts,
    'readingNow' => $readingNow,
  ];
};
