<?php

namespace App\DAO;

final class TurmaDAO extends DAO
{
  public function listAvailableForAluno(int $idAluno): array
  {
    $sql = "SELECT t.id_turma, t.nome AS turma, t.periodo, t.quantidade_vagas,
              c.id_curso, c.nome AS curso,
              COUNT(m.id_matricula) FILTER (
                WHERE m.status IN ('pendente', 'confirmada')
              ) AS matriculados
            FROM turma t
            JOIN curso c ON c.id_curso = t.id_curso
            LEFT JOIN matricula m ON m.id_turma = t.id_turma
            WHERE NOT EXISTS (
              SELECT 1
              FROM matricula existente
              JOIN turma turma_existente ON turma_existente.id_turma = existente.id_turma
              WHERE existente.id_aluno = :id_aluno
                AND turma_existente.id_curso = t.id_curso
                AND existente.status IN ('pendente', 'confirmada')
            )
            GROUP BY t.id_turma, c.id_curso
            HAVING COUNT(m.id_matricula) FILTER (
              WHERE m.status IN ('pendente', 'confirmada')
            ) < t.quantidade_vagas
            ORDER BY c.nome, t.nome";
    $stmt = parent::$conexao->prepare($sql);
    $stmt->execute(['id_aluno' => $idAluno]);
    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
  }

  public function listForProfessor(int $idProfessor): array
  {
    $sql = "SELECT t.id_turma, t.nome AS turma, t.periodo, t.quantidade_vagas,
              c.nome AS curso,
              a.id_aluno, a.nome AS aluno_nome, a.sobrenome AS aluno_sobrenome,
              a.email AS aluno_email, a.telefone AS aluno_telefone
            FROM turma t
            JOIN curso c ON c.id_curso = t.id_curso
            LEFT JOIN matricula m ON m.id_turma = t.id_turma
              AND m.status = 'confirmada'
            LEFT JOIN aluno a ON a.id_aluno = m.id_aluno
            WHERE t.id_professor = :id_professor
            ORDER BY c.nome, t.nome, a.nome, a.sobrenome";
    $stmt = parent::$conexao->prepare($sql);
    $stmt->execute(['id_professor' => $idProfessor]);
    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
  }
}
