<?php

use Kirby\Cms\Page;

class ArticlePage extends Page
{
  public function readingTime(): int
  {
    $html = '';
    if ($this->body()->isNotEmpty()) {
      $html .= $this->body()->toBlocks()->toHtml();
    }
    if ($this->text()->isNotEmpty()) {
      $html .= $this->text()->kt();
    }
    return reading_time_from_html($html);
  }

  public function summary(int $limit = 180): string
  {
    return page_summary($this, $limit);
  }

  public function publishedDate(): ?string
  {
    return $this->published_at()->isNotEmpty() ? $this->published_at()->value() : null;
  }

  public function updatedDate(): ?string
  {
    if ($this->updated_at()->isNotEmpty()) return $this->updated_at()->value();
    return $this->modified() ? date('Y-m-d', $this->modified()) : null;
  }
}

