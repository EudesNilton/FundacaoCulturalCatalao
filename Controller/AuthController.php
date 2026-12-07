<?php

namespace App\Controller;

use App\DAO\AuthDAO;

final class AuthController extends BaseController
{
  public static function login(): void
  {
    if (self::currentUser()) {
      self::redirect('/');
    }

    $error = null;
    $email = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      if (!self::validCsrf()) {
        http_response_code(419);
        $error = 'Sua sessão expirou. Atualize a página e tente novamente.';
      } else {
        $emailInput = $_POST['email'] ?? '';
        $passwordInput = $_POST['senha'] ?? '';
        $email = is_string($emailInput) ? trim($emailInput) : '';
        $password = is_string($passwordInput) ? $passwordInput : '';
        if (filter_var($email, FILTER_VALIDATE_EMAIL) && $password !== '') {
          $user = (new AuthDAO())->authenticate($email, $password);
          if ($user) {
            session_regenerate_id(true);
            $_SESSION['user'] = $user;
            self::redirect($user['role'] === 'secretaria' ? '/secretaria' : '/professor');
          }
        }

        $error = 'E-mail ou senha inválidos.';
      }
    }

    self::render('auth/login', [
      'pageTitle' => 'Entrar',
      'error' => $error,
      'email' => $email,
      'csrf' => self::csrfField(),
    ]);
  }

  public static function logout(): void
  {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
      http_response_code(405);
      return;
    }
    if (!self::validCsrf()) {
      http_response_code(419);
      self::flash('error', 'Sua sessão expirou. Entre novamente.');
      self::redirect('/login');
    }

    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
      $params = session_get_cookie_params();
      setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
      );
    }
    session_destroy();
    header('Location: /');
    exit;
  }
}
