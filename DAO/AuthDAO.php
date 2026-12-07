<?php

namespace App\DAO;

final class AuthDAO extends DAO
{
  public function authenticate(string $email, string $password): ?array
  {
    foreach ([
      ['table' => 'secretaria', 'id' => 'id_secretaria', 'role' => 'secretaria'],
      ['table' => 'professor', 'id' => 'id_professor', 'role' => 'professor'],
    ] as $identity) {
      $sql = "SELECT {$identity['id']} AS id, nome, sobrenome, email, senha
              FROM {$identity['table']} WHERE email = :email";
      $stmt = parent::$conexao->prepare($sql);
      $stmt->execute(['email' => $email]);
      $record = $stmt->fetch(\PDO::FETCH_ASSOC);

      if ($record && password_verify($password, $record['senha'])) {
        return [
          'id' => (int) $record['id'],
          'nome' => $record['nome'],
          'sobrenome' => $record['sobrenome'],
          'email' => $record['email'],
          'role' => $identity['role'],
        ];
      }
    }

    return null;
  }
}
