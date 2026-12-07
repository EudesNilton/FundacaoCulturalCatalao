<?php

namespace App\Controller;

use App\DAO\TurmaDAO;

final class ProfessorController extends BaseController
{
  public static function dashboard(): void
  {
    if (!self::requireRole('professor')) {
      return;
    }

    $user = self::currentUser();
    $rows = (new TurmaDAO())->listForProfessor((int) $user['id']);
    $turmas = [];
    foreach ($rows as $row) {
      $idTurma = (int) $row['id_turma'];
      if (!isset($turmas[$idTurma])) {
        $turmas[$idTurma] = [
          'id_turma' => $idTurma,
          'nome' => $row['turma'],
          'periodo' => $row['periodo'],
          'curso' => $row['curso'],
          'quantidade_vagas' => (int) $row['quantidade_vagas'],
          'alunos' => [],
        ];
      }
      if ($row['id_aluno'] !== null) {
        $turmas[$idTurma]['alunos'][] = [
          'nome' => $row['aluno_nome'] . ' ' . $row['aluno_sobrenome'],
          'email' => $row['aluno_email'],
          'telefone' => $row['aluno_telefone'],
        ];
      }
    }

    self::render('professor/dashboard', [
      'pageTitle' => 'Minhas turmas',
      'turmas' => array_values($turmas),
      'totalAlunos' => array_sum(array_map(
        static function (array $turma): int {
          return count($turma['alunos']);
        },
        $turmas
      )),
    ]);
  }
}
