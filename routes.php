<?php 

use App\Controller\AlunoController;


$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch($url)
{
  case '/':
    echo "Página inicial";
    break;
  case '/aluno':
    AlunoController::listar();
    break;
  
  case '/aluno/cadastro':
    AlunoController::cadastro();
    break;
    
}