<?php

namespace App\DAO;

use App\Model\Aluno;
use PDO;

final class AlunoDAO extends DAO
{
  public function __construct()
  {
    parent::__construct();
  }
  public function save(Aluno $model) : Aluno
  {
    return ($model->id_aluno == null) ? $this->insert($model) : $this->update($model);
  }
  public function insert(Aluno $model) : Aluno
  {

    $sql = "INSERT INTO aluno (nome, sobrenome, data_nascimento, email, telefone)
            VALUES (:nome, :sobrenome, :data_nascimento, :email, :telefone)
            RETURNING id_aluno";
    $stmt = parent::$conexao->prepare($sql);
    $stmt->bindValue(':nome', $model->nome);
    $stmt->bindValue(':sobrenome', $model->sobrenome);
    $stmt->bindValue(':data_nascimento', $model->data_nascimento ?: null);
    $stmt->bindValue(':email', $model->email);
    $stmt->bindValue(':telefone', $model->telefone ?: null);
    $stmt->execute();

    $model->id_aluno = (int) $stmt->fetchColumn();

    return $model;
  }

  public function update(Aluno $model): Aluno
  {
    $sql = "UPDATE aluno SET nome = :nome, sobrenome = :sobrenome,
            data_nascimento = :data_nascimento, email = :email, telefone = :telefone
            WHERE id_aluno = :id_aluno RETURNING id_aluno";
    $stmt = parent::$conexao->prepare($sql);
    $stmt->bindValue(':nome', $model->nome);
    $stmt->bindValue(':sobrenome', $model->sobrenome);
    $stmt->bindValue(':data_nascimento', $model->data_nascimento ?: null);
    $stmt->bindValue(':email', $model->email);
    $stmt->bindValue(':telefone', $model->telefone ?: null);
    $stmt->bindValue(':id_aluno', $model->id_aluno);
    $stmt->execute();

    $model->id_aluno = (int) $stmt->fetchColumn();

    return $model;
  }

  public function findById(int $id_aluno): ?array
  {
    $stmt = parent::$conexao->prepare("SELECT * FROM aluno WHERE id_aluno = :id_aluno");
    $stmt->execute(['id_aluno' => $id_aluno]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
  }

  public function listForSecretaria(): array
  {
    $sql = "SELECT a.id_aluno, a.nome, a.sobrenome, a.email, a.telefone,
              COUNT(m.id_matricula) FILTER (WHERE m.status = 'confirmada') AS total_cursos
            FROM aluno a
            LEFT JOIN matricula m ON m.id_aluno = a.id_aluno
            GROUP BY a.id_aluno
            ORDER BY a.nome, a.sobrenome";
    return parent::$conexao->query($sql)->fetchAll(PDO::FETCH_ASSOC);
  }

  public function listPreCadastros(): array
  {
    $sql = "SELECT a.id_aluno, a.nome, a.sobrenome, a.email, a.telefone
            FROM aluno a
            WHERE NOT EXISTS (
              SELECT 1 FROM matricula m
              WHERE m.id_aluno = a.id_aluno
                AND m.status IN ('pendente', 'confirmada')
            )
            ORDER BY a.id_aluno DESC";
    return parent::$conexao->query($sql)->fetchAll(PDO::FETCH_ASSOC);
  }

  public function selectById(int $id_aluno) : ?Aluno
  {
    $sql = "SELECT * FROM aluno WHERE id_aluno = :id_aluno";
    $stmt = parent::$conexao->prepare($sql);
    $stmt->bindValue(':id_aluno', $id_aluno);
    $stmt->execute();

    return $stmt->fetchObject("App\\Model\\Aluno") ?: null;
    
  }

  public function select() : array
  {
    $sql = "SELECT * FROM aluno";
    $stmt = parent::$conexao->prepare($sql);;
    $stmt->execute();


    return $stmt->fetchAll(DAO::FETCH_CLASS, "App\\Model\\Aluno");
    
  }

  public function delete(int $id_aluno): bool
  {
    $sql = "DELETE FROM aluno WHERE id_aluno = :id_aluno";
    $stmt = parent::$conexao->prepare($sql);
    $stmt->bindValue(':id_aluno', $id_aluno);
    
    return $stmt->execute();
    
  }
}