<?php

namespace App\Model;

use App\DAO\AlunoDAO;

final class Aluno
{
  public $id_aluno, $nome, $sobrenome, $data_nascimento, $email, $telefone;


  function save() : Aluno
  {
    return (new AlunoDAO())->save($this);
  }
  function getByID(int $id_aluno) : ?Aluno
  {
    return (new AlunoDAO())->selectById($id_aluno);
  }
  
  function getAllRows() : array
  {
    return (new AlunoDAO())->select();
  }

  function delete(int $id_aluno) : bool
  {
    return (new AlunoDAO())->delete($id_aluno);
  }
}