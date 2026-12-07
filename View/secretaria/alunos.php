<div class="page-heading">
  <div><div class="eyebrow">GESTÃO DE PESSOAS</div><h1>Alunos</h1><p>Consulte cadastros e encaminhe alunos para novas turmas.</p></div>
  <a class="button button-outline" href="/secretaria/matriculas">Ver matrículas</a>
</div>
<section class="content-card">
  <div class="section-heading"><div><h2>Todos os alunos</h2><p><?= count($alunos) ?> cadastro(s) encontrado(s). Um aluno pode fazer cursos diferentes.</p></div></div>
  <?php if (!$alunos): ?>
    <div class="empty-state"><span class="empty-icon">♧</span><strong>Nenhum aluno cadastrado</strong><p>Os pré-cadastros enviados aparecerão aqui.</p></div>
  <?php else: ?>
    <div class="table-wrap"><table>
      <thead><tr><th>Aluno</th><th>Contato</th><th>Cursos</th><th>Status</th><th>Ação</th></tr></thead>
      <tbody><?php foreach ($alunos as $aluno): ?>
        <tr>
          <td><strong><?= htmlspecialchars($aluno['nome'] . ' ' . $aluno['sobrenome'], ENT_QUOTES, 'UTF-8') ?></strong><small class="table-sub"><?= htmlspecialchars($aluno['email'], ENT_QUOTES, 'UTF-8') ?></small></td>
          <td><?= htmlspecialchars($aluno['telefone'] ?: '—', ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= (int) $aluno['total_cursos'] ?></td>
          <td>
            <?php if ((int) $aluno['total_cursos'] > 0): ?>
              <span class="badge badge-confirmed">Matriculado</span>
            <?php else: ?>
              <span class="badge badge-pending">Pré-cadastro</span>
            <?php endif; ?>
          </td>
          <td><a class="row-action" href="/secretaria/matricular?id_aluno=<?= (int) $aluno['id_aluno'] ?>">Escolher turma <span aria-hidden="true">→</span></a></td>
        </tr>
      <?php endforeach; ?></tbody>
    </table></div>
  <?php endif; ?>
</section>
<div class="inline-tip"><span>i</span><p><strong>Regra de matrícula:</strong> cada aluno pode participar de vários cursos, mas somente de uma turma ativa por curso. O sistema verifica vagas e conflitos ao confirmar.</p></div>
