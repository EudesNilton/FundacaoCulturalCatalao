<?php

namespace App\DAO;

use DomainException;
use PDO;

final class MatriculaDAO extends DAO
{
  public function enroll(int $idAluno, int $idTurma, int $idSecretaria): void
  {
    $connection = parent::$conexao;
    $connection->beginTransaction();

    try {
      $studentQuery = $connection->prepare(
        'SELECT id_aluno FROM aluno WHERE id_aluno = :id_aluno FOR UPDATE'
      );
      $studentQuery->execute(['id_aluno' => $idAluno]);
      if (!$studentQuery->fetchColumn()) {
        throw new DomainException('O aluno selecionado não foi encontrado.');
      }

      $classQuery = $connection->prepare(
        'SELECT id_turma, id_curso, quantidade_vagas
         FROM turma WHERE id_turma = :id_turma FOR UPDATE'
      );
      $classQuery->execute(['id_turma' => $idTurma]);
      $class = $classQuery->fetch(PDO::FETCH_ASSOC);
      if (!$class) {
        throw new DomainException('A turma selecionada não foi encontrada.');
      }

      $duplicateQuery = $connection->prepare(
        "SELECT 1
         FROM matricula m
         JOIN turma t ON t.id_turma = m.id_turma
         WHERE m.id_aluno = :id_aluno
           AND t.id_curso = :id_curso
           AND m.status IN ('pendente', 'confirmada')
         LIMIT 1"
      );
      $duplicateQuery->execute([
        'id_aluno' => $idAluno,
        'id_curso' => $class['id_curso'],
      ]);
      if ($duplicateQuery->fetchColumn()) {
        throw new DomainException('Este aluno já está matriculado em uma turma deste curso.');
      }

      $capacityQuery = $connection->prepare(
        "SELECT COUNT(*) FROM matricula
         WHERE id_turma = :id_turma AND status IN ('pendente', 'confirmada')"
      );
      $capacityQuery->execute(['id_turma' => $idTurma]);
      if ((int) $capacityQuery->fetchColumn() >= (int) $class['quantidade_vagas']) {
        throw new DomainException('Esta turma não possui vagas disponíveis.');
      }

      $insert = $connection->prepare(
        "INSERT INTO matricula
          (id_aluno, id_turma, id_secretaria, status, data_finalizacao)
         VALUES (:id_aluno, :id_turma, :id_secretaria, 'confirmada', CURRENT_TIMESTAMP)"
      );
      $insert->execute([
        'id_aluno' => $idAluno,
        'id_turma' => $idTurma,
        'id_secretaria' => $idSecretaria,
      ]);

      $connection->commit();
    } catch (\Throwable $exception) {
      if ($connection->inTransaction()) {
        $connection->rollBack();
      }
      throw $exception;
    }
  }

  public function dashboardStats(): array
  {
    $sql = "SELECT
              (SELECT COUNT(*) FROM aluno) AS alunos,
              (SELECT COUNT(*) FROM aluno a WHERE NOT EXISTS (
                SELECT 1 FROM matricula m WHERE m.id_aluno = a.id_aluno
                  AND m.status IN ('pendente', 'confirmada')
              )) AS pre_cadastros,
              (SELECT COUNT(*) FROM matricula WHERE status = 'confirmada') AS matriculas,
              (SELECT COUNT(*) FROM turma) AS turmas";
    return parent::$conexao->query($sql)->fetch(PDO::FETCH_ASSOC);
  }

  public function listAll(): array
  {
    $sql = "SELECT m.id_matricula, m.status, m.data_finalizacao,
              a.nome AS aluno_nome, a.sobrenome AS aluno_sobrenome,
              c.nome AS curso, t.nome AS turma,
              s.nome AS secretaria_nome
            FROM matricula m
            JOIN aluno a ON a.id_aluno = m.id_aluno
            JOIN turma t ON t.id_turma = m.id_turma
            JOIN curso c ON c.id_curso = t.id_curso
            LEFT JOIN secretaria s ON s.id_secretaria = m.id_secretaria
            ORDER BY m.id_matricula DESC";
    return parent::$conexao->query($sql)->fetchAll(PDO::FETCH_ASSOC);
  }
}
