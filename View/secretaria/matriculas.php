<div class="page-heading">
  <div><div class="eyebrow">ACOMPANHAMENTO</div><h1>Matrículas</h1><p>Histórico de solicitações e matrículas registradas no sistema.</p></div>
  <a class="button button-primary" href="/secretaria/alunos">Nova matrícula <span aria-hidden="true">→</span></a>
</div>
<section class="content-card">
  <div class="section-heading"><div><h2>Registros</h2><p><?= count($matriculas) ?> matrícula(s) no sistema.</p></div></div>
  <?php if (!$matriculas): ?>
    <div class="empty-state"><span class="empty-icon">▤</span><strong>Nenhuma matrícula ainda</strong><p>Quando a secretaria confirmar uma turma, o registro aparecerá aqui.</p></div>
  <?php else: ?>
    <div class="table-wrap"><table>
      <thead><tr><th>Aluno</th><th>Curso</th><th>Turma</th><th>Data</th><th>Status</th></tr></thead>
      <tbody><?php foreach ($matriculas as $matricula): ?>
        <tr>
          <td><strong><?= htmlspecialchars($matricula['aluno_nome'] . ' ' . $matricula['aluno_sobrenome'], ENT_QUOTES, 'UTF-8') ?></strong></td>
          <td><?= htmlspecialchars($matricula['curso'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($matricula['turma'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($matricula['data_finalizacao'] ? date('d/m/Y', strtotime($matricula['data_finalizacao'])) : '—', ENT_QUOTES, 'UTF-8') ?></td>
          <td><span class="badge <?= $matricula['status'] === 'confirmada' ? 'badge-confirmed' : ($matricula['status'] === 'recusada' ? 'badge-rejected' : 'badge-pending') ?>"><?= htmlspecialchars(ucfirst($matricula['status']), ENT_QUOTES, 'UTF-8') ?></span></td>
        </tr>
      <?php endforeach; ?></tbody>
    </table></div>
  <?php endif; ?>
</section>
