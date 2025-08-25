<?php
/** @var Kirby\Cms\Page $page */
$site = site();
$title = $page->isHomePage() ? site_name() : esc($page->title()) . ' – ' . site_name();
$desc  = esc($page->excerpt()->or($site->description())->value());
$url   = $page->url();
$image = hero_image($page) ?? ($site->ogImage()->toFile() ?: null);
$imageUrl = $image ? $image->url() : null;
?>
<!doctype html>
<html lang="en" data-theme="auto">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $title ?></title>
  <meta name="description" content="<?= $desc ?>">
  <link rel="preload" href="/assets/css/main.css" as="style">
  <link rel="stylesheet" href="/assets/css/main.css">
  <link rel="icon" href="/assets/icons/favicon.svg" type="image/svg+xml">
  <link rel="manifest" href="/site.webmanifest">
  <meta name="theme-color" content="#FAF7F2">

  <link rel="alternate" type="application/rss+xml" title="RSS" href="<?= url('feed') ?>">
  <link rel="alternate" type="application/feed+json" title="JSON Feed" href="<?= url('feed.json') ?>">

  <link rel="canonical" href="<?= $page->canonical_url()->or($url) ?>">

  <meta property="og:type" content="<?= $page->intendedTemplate()->name() === 'article' ? 'article' : 'website' ?>">
  <meta property="og:title" content="<?= esc($page->title()) ?>">
  <meta property="og:description" content="<?= $desc ?>">
  <meta property="og:url" content="<?= $url ?>">
  <?php if ($imageUrl): ?>
    <meta property="og:image" content="<?= absolute_url($imageUrl) ?>">
  <?php endif; ?>
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= esc($page->title()) ?>">
  <meta name="twitter:description" content="<?= $desc ?>">
  <?php if ($imageUrl): ?>
    <meta name="twitter:image" content="<?= absolute_url($imageUrl) ?>">
  <?php endif; ?>

  <script defer src="/assets/js/main.js"></script>

  <?php
  // JSON-LD
  $json = null;
  if ($page->intendedTemplate()->name() === 'article') {
    $json = [
      '@context' => 'https://schema.org',
      '@type' => 'BlogPosting',
      'headline' => $page->title()->value(),
      'datePublished' => iso_date($page->published_at()->value()),
      'dateModified'  => iso_date($page->updatedDate()),
      'description' => $desc,
      'url' => $url,
      'image' => $imageUrl ? absolute_url($imageUrl) : null,
      'author' => [
        '@type' => 'Person',
        'name' => site_name(),
      ],
    ];
  } elseif (in_array($page->intendedTemplate()->name(), ['default','home','about','now'])) {
    $json = [
      '@context' => 'https://schema.org',
      '@type' => 'Person',
      'name' => site_name(),
      'url' => $site->url(),
    ];
  } elseif ($page->intendedTemplate()->name() === 'book') {
    $json = [
      '@context' => 'https://schema.org',
      '@type' => 'Book',
      'name' => $page->title()->value(),
      'author' => $page->author()->value(),
      'image' => $imageUrl ? absolute_url($imageUrl) : null,
      'url' => $url,
    ];
  }
  if ($json): ?>
    <script type="application/ld+json"><?= json_encode(array_filter($json), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
  <?php endif; ?>
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>

