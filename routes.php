<?php 

use App\Controller\AuthController;
use App\Controller\HomeController;
use App\Controller\PreCadastroController;
use App\Controller\ProfessorController;
use App\Controller\SecretariaController;


$url = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$url = rtrim($url, '/') ?: '/';

switch ($url) {
  case '/':
    HomeController::index();
    break;
  case '/login':
    AuthController::login();
    break;
  case '/sair':
    AuthController::logout();
    break;
  case '/pre-cadastro':
    PreCadastroController::create();
    break;
  case '/secretaria':
    SecretariaController::dashboard();
    break;
  case '/secretaria/alunos':
    SecretariaController::alunos();
    break;
  case '/secretaria/matricular':
    SecretariaController::matricular();
    break;
  case '/secretaria/matriculas':
    SecretariaController::matriculas();
    break;
  case '/professor':
    ProfessorController::dashboard();
    break;
  default:
    http_response_code(404);
    echo '<!doctype html><html lang="pt-BR"><meta charset="utf-8"><title>Página não encontrada</title>'
      . '<body><h1>Página não encontrada</h1><p><a href="/">Voltar ao início</a></p></body></html>';
}