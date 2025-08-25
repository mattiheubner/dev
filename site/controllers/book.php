<?php

return function () {
  $quotes = page()->quotes()->toStructure();
  return [
    'quotes' => $quotes,
  ];
};

