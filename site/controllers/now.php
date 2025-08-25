<?php

return function () {
  $manual = page()->manual_updated_at()->value();
  $updated = $manual ?: (page()->modified() ? date('Y-m-d', page()->modified()) : null);
  return [
    'lastUpdated' => $updated,
  ];
};

