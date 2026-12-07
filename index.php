<?php

error_reporting(E_ALL);
ini_set('display_errors', '0');

include "config.php";
include "autoload.php";

session_set_cookie_params([
    'httponly' => true,
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
]);
session_start();

try {
    require "routes.php";
} catch (Throwable $exception) {
    error_log((string) $exception);
    http_response_code(500);
    echo '<!doctype html><html lang="pt-BR"><meta charset="utf-8"><title>Erro</title>'
        . '<body><h1>Não foi possível concluir a operação</h1>'
        . '<p>Tente novamente. Se o problema continuar, contate o responsável pelo sistema.</p></body></html>';
}