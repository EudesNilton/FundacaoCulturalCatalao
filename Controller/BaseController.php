<?php

namespace App\Controller;

abstract class BaseController
{
  protected static function render(string $view, array $data = []): void
  {
    extract($data, EXTR_SKIP);
    ob_start();
    require VIEWS . DIRECTORY_SEPARATOR . $view . '.php';
    $content = ob_get_clean();
    require VIEWS . DIRECTORY_SEPARATOR . 'layout.php';
  }

  protected static function requireRole(string $role): bool
  {
    $user = self::currentUser();
    if (!$user || $user['role'] !== $role) {
      self::flash('error', 'Entre com um usuário autorizado para acessar esta área.');
      self::redirect('/login');
      return false;
    }

    return true;
  }

  protected static function currentUser(): ?array
  {
    return isset($_SESSION['user']) && is_array($_SESSION['user'])
      ? $_SESSION['user']
      : null;
  }

  protected static function redirect(string $path): void
  {
    header('Location: ' . $path);
    exit;
  }

  protected static function flash(string $type, string $message): void
  {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
  }

  public static function consumeFlash(): ?array
  {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
  }

  protected static function csrfField(): string
  {
    if (empty($_SESSION['csrf_token'])) {
      $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return '<input type="hidden" name="csrf_token" value="'
      . htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') . '">';
  }

  public static function csrfFieldForLayout(): string
  {
    return self::csrfField();
  }

  protected static function validCsrf(): bool
  {
    return isset($_SESSION['csrf_token'], $_POST['csrf_token'])
      && is_string($_POST['csrf_token'])
      && hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']);
  }

  protected static function escape(?string $value): string
  {
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
  }
}
