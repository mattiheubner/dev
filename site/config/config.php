<?php

use Kirby\Cms\Response;
use Kirby\Toolkit\Str;

require_once __DIR__ . '/../helpers.php';

return [
  // Set to true locally if desired
  'debug' => false,
  // Make Writing the homepage
  'home'  => 'writing',

  'date' => [
    'handler' => 'intl',
    'locale'  => 'en_US',
  ],

  // Thumbs defaults
  'thumbs' => [
    'quality' => 82,
    'format'  => 'webp',
  ],

  // Global routes
  'routes' => [
    // Tags index
    [
      'pattern' => 'tags',
      'action' => function () {
        $writing = page('writing');
        $articles = $writing ? $writing->children()->listed() : pages()->filterBy('intendedTemplate', 'article');
        $counts = [];
        foreach ($articles as $a) {
          foreach ($a->tags()->split(',') as $raw) {
            $name = trim($raw);
            if ($name === '') continue;
            $slug = tag_slug($name);
            if (!isset($counts[$slug])) {
              $counts[$slug] = ['name' => $name, 'slug' => $slug, 'count' => 0];
            }
            $counts[$slug]['count']++;
          }
        }
        usort($counts, fn($a, $b) => strcasecmp($a['name'], $b['name']));
        return kirby()->render('tags', [
          'tags' => $counts,
          'title' => 'Tags',
        ]);
      }
    ],

    // Single tag listing
    [
      'pattern' => 'tags/(:any)',
      'action' => function (string $tag) {
        $writing = page('writing');
        $articles = $writing ? $writing->children()->listed() : pages()->filterBy('intendedTemplate', 'article');
        $normalized = tag_slug($tag);
        $filtered = $articles->filter(function ($p) use ($normalized) {
          $set = array_map('tag_slug', $p->tags()->split(','));
          return in_array($normalized, $set, true);
        });
        $tagName = $filtered->isNotEmpty() ? first_matching_tag_name($filtered, $normalized) : Str::ucfirst(Str::replace($tag, '-', ' '));
        $title = 'Posts tagged “' . $tagName . '”';
        return kirby()->render('tag', [
          'tag'      => $tagName,
          'tagSlug'  => $normalized,
          'articles' => $filtered->sortBy('published_at', 'desc'),
          'title'    => $title,
        ]);
      }
    ],

    // RSS 2.0 feed
    [
      'pattern' => 'feed',
      'action' => function () {
        $writing = page('writing');
        $articles = $writing ? $writing->children()->listed()->sortBy('published_at', 'desc')->limit(20) : pages()->filterBy('intendedTemplate', 'article')->sortBy('published_at', 'desc')->limit(20);
        $html = kirby()->render('feed', ['items' => $articles]);
        return new Response($html, 'application/rss+xml; charset=utf-8');
      }
    ],

    // JSON Feed
    [
      'pattern' => 'feed.json',
      'action' => function () {
        $writing = page('writing');
        $articles = $writing ? $writing->children()->listed()->sortBy('published_at', 'desc')->limit(20) : pages()->filterBy('intendedTemplate', 'article')->sortBy('published_at', 'desc')->limit(20);
        $json = kirby()->render('feed.json', ['items' => $articles]);
        return new Response($json, 'application/feed+json; charset=utf-8');
      }
    ],

    // Sitemap
    [
      'pattern' => 'sitemap.xml',
      'action' => function () {
        $pages = site()->pages()->index()->listed();
        $xml = kirby()->render('sitemap.xml', ['pages' => $pages]);
        return new Response($xml, 'application/xml; charset=utf-8');
      }
    ],

    // Search JSON (progressive enhancement/API-lite)
    [
      'pattern' => 'search.json',
      'action' => function () {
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
              $results[] = [
                'title' => $p->title()->value(),
                'url'   => $p->url(),
                'summary' => page_summary($p),
                'type'  => $p->intendedTemplate()->name(),
              ];
            }
          }
        }
        return new Response(json_encode([
          'query' => $q,
          'count' => count($results),
          'results' => $results,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'application/json; charset=utf-8');
      }
    ],

    // Redirect legacy /blog paths to /writing
    [
      'pattern' => 'blog/(:all?)',
      'action' => function ($rest = null) {
        return go('writing' . ($rest ? '/' . $rest : ''));
      }
    ],
  ],
];
