<?php

use Kirby\Cms\File;
use Kirby\Cms\Page;
use Kirby\Toolkit\Str;

function site_name(): string {
  return site()->title()->or('My Site')->value();
}

function tag_slug(string $tag): string {
  return Str::slug($tag);
}

function tag_url(string $tag): string {
  return url('tags/' . tag_slug($tag));
}

function first_matching_tag_name($pages, string $slug): string {
  foreach ($pages as $p) {
    foreach ($p->tags()->split(',') as $t) {
      if (tag_slug($t) === $slug) return trim($t);
    }
  }
  return Str::ucfirst(Str::replace($slug, '-', ' '));
}

function fmt_date(?string $date, string $format = 'F j, Y'): ?string {
  if (!$date) return null;
  $ts = strtotime($date);
  if (!$ts) return null;
  return date($format, $ts);
}

function iso_date(?string $date): ?string {
  if (!$date) return null;
  $ts = strtotime($date);
  if (!$ts) return null;
  return date('c', $ts);
}

function absolute_url(string $path): string {
  $base = site()->url();
  if (Str::startsWith($path, 'http')) return $path;
  return rtrim($base, '/') . '/' . ltrim($path, '/');
}

function hero_image(Page $page): ?File {
  if ($page->hero()->isNotEmpty() && ($file = $page->hero()->toFile())) return $file;
  if ($first = $page->image()) return $first;
  return null;
}

function page_summary(Page $page, int $limit = 180): string {
  if ($page->excerpt()->isNotEmpty()) {
    return esc($page->excerpt()->value());
  }

  $text = '';
  if (method_exists($page, 'body') && $page->body()->isNotEmpty()) {
    $text = strip_tags($page->body()->toBlocks()->toHtml());
  } elseif ($page->text()->isNotEmpty()) {
    $text = strip_tags($page->text()->kt());
  }

  $text = preg_replace('/\s+/', ' ', trim($text));
  if (Str::length($text) <= $limit) return $text;
  return Str::substr($text, 0, $limit - 1) . '…';
}

function reading_time_from_html(string $html): int {
  $words = str_word_count(strip_tags($html));
  return max(1, (int) ceil($words / 200));
}

function page_breadcrumbs(Page $page): array {
  $items = [];
  foreach ($page->parents()->listed() as $p) $items[] = $p;
  $items[] = $page;
  return $items;
}

