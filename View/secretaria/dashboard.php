<div class="page-heading">
  <div><div class="eyebrow">ESPAÇO DA SECRETARIA</div><h1>Visão geral</h1><p>Acompanhe os pré-cadastros e as matrículas da Fundação.</p></div>
  <a class="button button-primary" href="/secretaria/alunos">Gerenciar alunos <span aria-hidden="true">→</span></a>
</div>
<section class="stats-grid">
  <article class="stat-card"><div class="stat-icon icon-violet">♧</div><div class="stat-label">Alunos cadastrados</div><div class="stat-number"><?= (int) $stats['alunos'] ?></div><div class="stat-foot">Cadastros no sistema</div></article>
  <article class="stat-card"><div class="stat-icon icon-amber">◷</div><div class="stat-label">Aguardando matrícula</div><div class="stat-number"><?= (int) $stats['pre_cadastros'] ?></div><div class="stat-foot">Pré-cadastros sem turma</div></article>
  <article class="stat-card"><div class="stat-icon icon-green">✓</div><div class="stat-label">Matrículas confirmadas</div><div class="stat-number"><?= (int) $stats['matriculas'] ?></div><div class="stat-foot">Alunos em cursos</div></article>
  <article class="stat-card"><div class="stat-icon icon-blue">▦</div><div class="stat-label">Turmas disponíveis</div><div class="stat-number"><?= (int) $stats['turmas'] ?></div><div class="stat-foot">Turmas cadastradas</div></article>
</section>
<section class="content-card">
  <div class="section-heading"><div><h2>Pré-cadastros recentes</h2><p>Alunos que ainda não possuem uma matrícula ativa.</p></div><a class="text-link" href="/secretaria/alunos">Ver todos <span aria-hidden="true">→</span></a></div>
  <?php if (!$preCadastros): ?>
    <div class="empty-state"><span class="empty-icon">✓</span><strong>Tudo em dia</strong><p>Não há pré-cadastros aguardando matrícula.</p></div>
  <?php else: ?>
    <div class="table-wrap"><table>
      <thead><tr><th>Aluno</th><th>E-mail</th><th>Telefone</th><th>Situação</th><th></th></tr></thead>
      <tbody><?php foreach (array_slice($preCadastros, 0, 6) as $aluno): ?>
        <tr>
          <td><strong><?= htmlspecialchars($aluno['nome'] . ' ' . $aluno['sobrenome'], ENT_QUOTES, 'UTF-8') ?></strong></td>
          <td><?= htmlspecialchars($aluno['email'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($aluno['telefone'] ?: '—', ENT_QUOTES, 'UTF-8') ?></td>
          <td><span class="badge badge-pending">Aguardando</span></td>
          <td><a class="row-action" href="/secretaria/matricular?id_aluno=<?= (int) $aluno['id_aluno'] ?>">Matricular <span aria-hidden="true">→</span></a></td>
        </tr>
      <?php endforeach; ?></tbody>
    </table></div>
  <?php endif; ?>
</section>
<section class="content-card">
  <div class="section-heading"><div><h2>Atividade recente</h2><p>Últimas matrículas confirmadas.</p></div><a class="text-link" href="/secretaria/matriculas">Ver matrículas <span aria-hidden="true">→</span></a></div>
  <?php if (!$recentEnrollments): ?>
    <div class="empty-state compact"><p>Ainda não há matrículas confirmadas.</p></div>
  <?php else: ?>
    <div class="table-wrap"><table>
      <thead><tr><th>Aluno</th><th>Curso</th><th>Turma</th><th>Situação</th></tr></thead>
      <tbody><?php foreach ($recentEnrollments as $matricula): ?>
        <tr>
          <td><strong><?= htmlspecialchars($matricula['aluno_nome'] . ' ' . $matricula['aluno_sobrenome'], ENT_QUOTES, 'UTF-8') ?></strong></td>
          <td><?= htmlspecialchars($matricula['curso'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($matricula['turma'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><span class="badge badge-confirmed">Confirmada</span></td>
        </tr>
      <?php endforeach; ?></tbody>
    </table></div>
  <?php endif; ?>
</section>
