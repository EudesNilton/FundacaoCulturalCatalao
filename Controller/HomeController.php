<?php

namespace App\Controller;

final class HomeController extends BaseController
{
  public static function index(): void
  {
    $user = self::currentUser();
    if ($user) {
      self::redirect($user['role'] === 'secretaria' ? '/secretaria' : '/professor');
    }

    self::render('home', ['pageTitle' => 'Início']);
  }
}
