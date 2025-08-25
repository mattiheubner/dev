<?php
header('Content-Type: application/feed+json; charset=utf-8');
$site = site();
$feed = [
  'version' => 'https://jsonfeed.org/version/1.1',
  'title' => site_name(),
  'home_page_url' => $site->url(),
  'feed_url' => url('feed.json'),
  'items' => []
];
foreach ($items as $item) {
  $entry = [
    'id' => $item->url(),
    'url' => $item->url(),
    'title' => $item->title()->value(),
    'content_text' => $item->summary(280),
    'date_published' => $item->published_at()->isNotEmpty() ? iso_date($item->published_at()->value()) : null,
  ];
  if ($img = hero_image($item)) {
    $entry['image'] = $img->url();
  }
  $feed['items'][] = array_filter($entry);
}
echo json_encode($feed, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

