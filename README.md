# mattiheubner.com — Kirby 4 “Homey Minimalism”

A warm, minimal personal site built from first principles with Kirby CMS (v4+). It ships a small set of pages, semantic templates, tidy CSS, and progressive enhancement. No external CDNs. JS is optional.

## What’s Included

- Writing (homepage), Articles (index/article/tags/archives), Library (reading/finished/wishlist), Now, About, Search
- Tags index (`/tags`) and tag pages (`/tags/{tag}`)
- Feeds: RSS (`/feed`) and JSON Feed (`/feed.json`)
- SEO: sitemap.xml, robots.txt, canonical URLs, OG/Twitter, JSON‑LD
- Accessibility: landmarks, skip‑link, visible focus, color contrast AA
- Performance: < 5KB JS, no fonts by default, responsive images

## Project Structure

- `site/config/config.php` — routes (tags, feeds, sitemap), thumbs defaults
- `site/blueprints/` — site + pages + blocks
- `site/templates/` — page templates (+ `tags`, `tag`, `feed`, `feed.json`, `sitemap.xml`)
- `site/snippets/` — head, header, footer, blocks, cards, pagination, breadcrumbs
- `site/controllers/` — controllers for dynamic pages
- `site/models/article.php` — computed `readingTime()` and `summary()`
- `site/helpers.php` — helpers (dates, tags, urls, summaries)
- `public/assets/` — `css/main.css`, `js/main.js`, icons, `site.webmanifest`
- `content/` — sample content (3 posts, 6 books, now, about)

Assumes Kirby core is installed via Composer (do not vendor Kirby into this repo).

## Local Setup

1. Install dependencies (Kirby 5.0.3+) via Composer in project root:
   - `composer require getkirby/cms:^5`
2. Ensure your web root points to the `public/` directory.
3. Set write permissions for `site/accounts`, `content`, and `media` (thumbs cache) as needed by your environment.
4. Visit the site locally (e.g., `http://localhost:8000`) or use PHP’s built‑in server with the public front controller:
   - `php -S localhost:8000 -t public`

### Panel (CMS)

- Enable the Panel by creating an account at `/panel`.
- Blueprints provide fields for all pages. The site blueprint includes navigation order, description, and default social image.

## Content Model

- Home (`content/1_home`) — intro, featured posts (auto/manual), reading shelf toggle
- Blog (`content/blog`) — posts live in dated folders; fields: title, subtitle, dates, hero, excerpt, tags, blocks/text
- Books (`content/books`) — child pages per book; fields: title, author, cover, status, progress, rating, notes/quotes
- Now (`content/now`) — rich text/blocks; “Last updated” auto from file’s modified date or optional manual override
- About (`content/about`) — markdown body and optional portrait
- Search (`content/search`) — server-rendered results with progressive enhancement

Blocks supported: text, image (with alt + caption), quote, code, divider.

## Routes & URLs

- `/` — Home
- `/writing` — Paginated index, archive by `?year=` and tag filter via `/tags/{tag}`
- `/writing/{slug}` — Article
  - Legacy `/blog/...` redirects to `/writing/...`
- `/tags` — All tags with counts
- `/tags/{tag}` — Tag listing
- `/books` — Library (tabs: Reading, Finished, Wishlist; no‑JS fallback via `?status=`)
- `/books/{slug}` — Book detail
- `/now` — Now page
- `/about` — About page
- `/search` — Server search over articles/books/now
- `/feed` — RSS 2.0
- `/feed.json` — JSON Feed
- `/sitemap.xml` — Sitemap

## Accessibility

- Landmarks (`header`, `main`, `footer`), skip‑link, visible focus styles
- Semantic headings; comfortable line-length (~65ch) and generous spacing
- Responsive images with lazy‑loading and natural dimensions to reduce CLS
- Reduced motion support via `prefers-reduced-motion`

## Performance

- No external fonts (system stacks). You can self-host a typeface by adding `@font-face` and swapping `--font-sans`/`--font-serif` in `public/assets/css/main.css`.
- Minimal JS (`public/assets/js/main.js`) for theme toggle, tabs, and instant filtering. Works without JS.
- Thumbs are set to WebP by default (config). Adjust per your needs.

## Theming

Edit tokens at the top of `public/assets/css/main.css`:

- `--bg`, `--fg`, `--muted`, `--accent`, `--accent-2`, `--paper`
- `--radius`, `--shadow`
- Swap `--font-sans`/`--font-serif` for self-hosted fonts if desired.

Dark mode uses `prefers-color-scheme`; users can override via the theme toggle (persisted in `localStorage`).

## Search

- Server-side: `/search?q=term` filters across titles and body text (articles + books + now). Results render as HTML.
- Client enhancement: instant filtering of rendered results as you type.
- JSON API (optional) can be added later if you need programmatic access.

## Feeds

- RSS: `/feed` (includes absolute URLs and hero images as enclosures when present)
- JSON Feed: `/feed.json`

## Deployment

- Point your webroot to `public/`.
- Ensure `content/` and `media/` are writable by the web server for uploads and thumbs.
- Cache: consider enabling page cache or a reverse proxy in production.

### Apache (.htaccess)

Place an `.htaccess` in `public/` (Kirby ships a sample) to route all requests to `index.php`. Ensure media and assets are directly accessible.

### Nginx (snippet)

```
location / {
  try_files $uri $uri/ /index.php?$query_string;
}
location ~ \.(php)$ {
  include fastcgi_params;
  fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
  fastcgi_pass unix:/run/php/php-fpm.sock; # adjust
}
location /media/ { try_files $uri =404; }
location /assets/ { try_files $uri =404; }
```

## Adding Content

- New post: create a child under `content/blog/` using the Panel (blueprint `article`). Add a hero image (optional), dates, tags, and body blocks.
- New book: add a child under `content/books/` (blueprint `book`). Set status and progress; add quotes in the structure field.
- Now update: edit the Now page body; the “Last updated” date updates automatically (or set the manual override field).

## Notes

- This repo intentionally omits Kirby core. Install via Composer.
- Icons are inline SVG; replace in `public/assets/icons/` if you prefer your own.
- If you enable the Panel in production, protect it (basic auth or IP allowlist).

## Extending

- Projects page: add a `projects` blueprint + template and link it in the header.
- Analytics: self-hosted, privacy-friendly options like Plausible or Umami.
- IndieWeb: add Webmentions, microformats (`h-entry`, `h-card`), and a `/links` page.
- Comments: keep them lightweight (e.g., Staticman) or use notes/posts as responses.

---

Built with care. If you need help tailoring the palette or typography, tweak the CSS tokens and rhythm comments in `main.css`.
