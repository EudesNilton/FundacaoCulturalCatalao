<?php

namespace App\DAO;

use App\Model\Aluno;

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

    $sql = "INSERT INTO aluno (nome, email) VALUES (:nome, :email) RETURNING id_aluno";
    $stmt = parent::$conexao->prepare($sql);
    $stmt->bindValue(':nome', $model->nome);
    $stmt->bindValue(':email', $model->email);
    $stmt->execute();

    $model->id_aluno = parent::$conexao->lastInsertId();

    return $model;
  }

  public function update(Aluno $model): Aluno
  {
    $sql = "UPDATE aluno SET nome = :nome, email = :email WHERE id_aluno = :id_aluno RETURNING id_aluno";
    $stmt = parent::$conexao->prepare($sql);
    $stmt->bindValue(':nome', $model->nome);
    $stmt->bindValue(':email', $model->email);
    $stmt->bindValue(':id_aluno', $model->id_aluno);
    $stmt->execute();

    $model->id_aluno = parent::$conexao->lastInsertId();

    return $model;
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