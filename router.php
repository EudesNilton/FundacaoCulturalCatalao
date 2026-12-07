<?php

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$assetPrefix = '/View/assets/';

if (PHP_SAPI === 'cli-server' && strpos($path, $assetPrefix) === 0) {
  $assetRoot = realpath(__DIR__ . DIRECTORY_SEPARATOR . 'View' . DIRECTORY_SEPARATOR . 'assets');
  $assetPath = realpath(
    __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, ltrim($path, '/'))
  );

  if ($assetRoot && $assetPath
    && strpos($assetPath, $assetRoot . DIRECTORY_SEPARATOR) === 0
    && is_file($assetPath)) {
    return false;
  }
}

require __DIR__ . DIRECTORY_SEPARATOR . 'index.php';
