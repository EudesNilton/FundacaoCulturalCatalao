<?php

spl_autoload_register(function ($nome_da_classe)
{
    if (strpos($nome_da_classe, 'App\\') !== 0) {
        return;
    }

    $nome_da_classe = substr($nome_da_classe, 4);
    $arquivo = BASE_DIR . "/" . str_replace('\\', '/', $nome_da_classe) . ".php";

    if (file_exists($arquivo)) {
        require_once $arquivo;
    }
});