<?php

namespace App\Controller;

use App\DAO\AlunoDAO;
use App\Model\Aluno;
use PDOException;

final class PreCadastroController extends BaseController
{
  public static function create(): void
  {
    $errors = [];
    $values = [
      'nome' => '',
      'sobrenome' => '',
      'data_nascimento' => '',
      'email' => '',
      'telefone' => '',
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      foreach ($values as $field => $default) {
        $input = $_POST[$field] ?? $default;
        $values[$field] = is_string($input) ? trim($input) : '';
      }

      if (!self::validCsrf()) {
        $errors[] = 'Sua sessão expirou. Atualize a página e tente novamente.';
        http_response_code(419);
      } else {
        if ($values['nome'] === '' || self::characterLength($values['nome']) > 100) {
          $errors[] = 'Informe um nome com até 100 caracteres.';
        }
        if ($values['sobrenome'] === '' || self::characterLength($values['sobrenome']) > 100) {
          $errors[] = 'Informe um sobrenome com até 100 caracteres.';
        }
        if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)
          || self::characterLength($values['email']) > 150) {
          $errors[] = 'Informe um e-mail válido.';
        }
        if (self::characterLength($values['telefone']) > 20) {
          $errors[] = 'O telefone deve ter até 20 caracteres.';
        }
        if ($values['data_nascimento'] !== '') {
          $date = \DateTime::createFromFormat('!Y-m-d', $values['data_nascimento']);
          if (!$date || $date->format('Y-m-d') !== $values['data_nascimento']
            || $date > new \DateTime('today')) {
            $errors[] = 'Informe uma data de nascimento válida.';
          }
        }
      }

      if (!$errors) {
        $aluno = new Aluno();
        $aluno->nome = $values['nome'];
        $aluno->sobrenome = $values['sobrenome'];
        $aluno->data_nascimento = $values['data_nascimento'] ?: null;
        $aluno->email = $values['email'];
        $aluno->telefone = $values['telefone'];

        try {
          (new AlunoDAO())->save($aluno);
          self::flash('success', 'Pré-cadastro enviado. A secretaria fará a matrícula em uma turma.');
          self::redirect('/');
        } catch (PDOException $exception) {
          if ($exception->getCode() === '23505') {
            $errors[] = 'Este e-mail já possui um cadastro. Fale com a secretaria para atualizar seus dados.';
          } else {
            error_log((string) $exception);
            $errors[] = 'Não foi possível enviar o pré-cadastro agora. Tente novamente mais tarde.';
          }
        }
      }
    }

    self::render('public/pre-cadastro', [
      'pageTitle' => 'Pré-cadastro de aluno',
      'values' => $values,
      'errors' => $errors,
      'csrf' => self::csrfField(),
    ]);
  }

  private static function characterLength(string $value): int
  {
    $matched = preg_match_all('/./us', $value, $characters);
    return $matched === false ? strlen($value) : $matched;
  }
}
