<?php

define('BASE_DIR', __DIR__);
define('VIEWS', BASE_DIR . DIRECTORY_SEPARATOR . 'View');

$_ENV['db']['host'] = getenv('DB_HOST') ?: 'localhost';
$_ENV['db']['port'] = getenv('DB_PORT') ?: '5432';
$_ENV['db']['user'] = getenv('DB_USER') ?: 'postgres';
$_ENV['db']['pass'] = getenv('DB_PASSWORD') ?: '';
$_ENV['db']['database'] = getenv('DB_NAME') ?: 'FundacaoCulturalCatalao';