<?php

define('BASE_DIR', dirname(__FILE__, 1));
define('VIEWS', BASE_DIR . '/View');

$_ENV['db']['host'] = 'localhost:5432';
$_ENV['db']['user'] = 'postgres';
$_ENV['db']['pass'] = '12345678';
$_ENV['db']['database'] = 'FundacaoCulturalCatalao';