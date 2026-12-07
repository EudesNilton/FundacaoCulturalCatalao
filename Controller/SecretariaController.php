<?php

namespace App\Controller;

use App\DAO\MatriculaDAO;
use App\DAO\TurmaDAO;
use App\Model\Aluno;
use DomainException;
use PDOException;

final class SecretariaController extends BaseController
{
  public static function dashboard(): void
  {
    if (!self::requireRole('secretaria')) {
      return;
    }

    $matriculas = new MatriculaDAO();
    self::render('secretaria/dashboard', [
      'pageTitle' => 'Painel da secretaria',
      'stats' => $matriculas->dashboardStats(),
      'preCadastros' => (new Aluno())->getPreCadastros(),
      'recentEnrollments' => array_slice($matriculas->listAll(), 0, 6),
    ]);
  }

  public static function alunos(): void
  {
    if (!self::requireRole('secretaria')) {
      return;
    }

    self::render('secretaria/alunos', [
      'pageTitle' => 'Alunos',
      'alunos' => (new Aluno())->getForSecretaria(),
    ]);
  }

  public static function matricular(): void
  {
    if (!self::requireRole('secretaria')) {
      return;
    }

    $rawIdAluno = $_SERVER['REQUEST_METHOD'] === 'POST'
      ? ($_POST['id_aluno'] ?? null)
      : ($_GET['id_aluno'] ?? null);
    $idAluno = is_scalar($rawIdAluno)
      ? filter_var($rawIdAluno, FILTER_VALIDATE_INT)
      : false;
    if (!$idAluno || $idAluno < 1) {
      self::flash('error', 'Selecione um aluno válido.');
      self::redirect('/secretaria/alunos');
    }

    $alunoModel = new Aluno();
    $aluno = $alunoModel->findById($idAluno);
    if (!$aluno) {
      self::flash('error', 'O aluno selecionado não foi encontrado.');
      self::redirect('/secretaria/alunos');
    }

    $error = null;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      if (!self::validCsrf()) {
        http_response_code(419);
        $error = 'Sua sessão expirou. Atualize a página e tente novamente.';
      } else {
        $rawIdTurma = $_POST['id_turma'] ?? null;
        $idTurma = is_scalar($rawIdTurma)
          ? filter_var($rawIdTurma, FILTER_VALIDATE_INT)
          : false;
        if (!$idTurma || $idTurma < 1) {
          $error = 'Selecione uma turma válida.';
        } else {
          try {
            $user = self::currentUser();
            (new MatriculaDAO())->enroll($idAluno, $idTurma, (int) $user['id']);
            self::flash('success', 'Matrícula confirmada com sucesso.');
            self::redirect('/secretaria/alunos');
          } catch (DomainException $exception) {
            $error = $exception->getMessage();
          } catch (PDOException $exception) {
            error_log((string) $exception);
            $error = 'Não foi possível concluir a matrícula. Atualize a página e tente novamente.';
          }
        }
      }
    }

    self::render('secretaria/matricular', [
      'pageTitle' => 'Matricular aluno',
      'aluno' => $aluno,
      'turmas' => (new TurmaDAO())->listAvailableForAluno($idAluno),
      'error' => $error,
      'csrf' => self::csrfField(),
    ]);
  }

  public static function matriculas(): void
  {
    if (!self::requireRole('secretaria')) {
      return;
    }

    self::render('secretaria/matriculas', [
      'pageTitle' => 'Matrículas',
      'matriculas' => (new MatriculaDAO())->listAll(),
    ]);
  }
}
