<div class="page-heading">
  <div><div class="eyebrow">ESPAÇO DO PROFESSOR</div><h1>Minhas turmas</h1><p>Consulte suas turmas e a lista de alunos matriculados.</p></div>
</div>
<section class="stats-grid stats-grid-teacher">
  <article class="stat-card"><div class="stat-icon icon-violet">▦</div><div class="stat-label">Turmas atribuídas</div><div class="stat-number"><?= count($turmas) ?></div><div class="stat-foot">Turmas sob sua responsabilidade</div></article>
  <article class="stat-card"><div class="stat-icon icon-green">♧</div><div class="stat-label">Alunos matriculados</div><div class="stat-number"><?= (int) $totalAlunos ?></div><div class="stat-foot">Somando todas as suas turmas</div></article>
</section>
<?php if (!$turmas): ?>
  <section class="content-card"><div class="empty-state"><span class="empty-icon">▦</span><strong>Nenhuma turma atribuída</strong><p>Quando a secretaria vincular uma turma ao seu cadastro, ela aparecerá nesta página.</p></div></section>
<?php else: ?>
  <div class="class-grid">
    <?php foreach ($turmas as $turma): ?>
      <section class="content-card class-card">
        <div class="class-card-top"><span class="class-icon">✳</span><span class="badge badge-neutral"><?= count($turma['alunos']) ?> aluno(s)</span></div>
        <div class="eyebrow"><?= htmlspecialchars($turma['curso'], ENT_QUOTES, 'UTF-8') ?></div>
        <h2><?= htmlspecialchars($turma['nome'], ENT_QUOTES, 'UTF-8') ?></h2>
        <p class="class-period"><?= htmlspecialchars($turma['periodo'] ?: 'Período não definido', ENT_QUOTES, 'UTF-8') ?> <span>·</span> <?= count($turma['alunos']) ?>/<?= (int) $turma['quantidade_vagas'] ?> vagas ocupadas</p>
        <div class="roster">
          <h3>Alunos da turma</h3>
          <?php if (!$turma['alunos']): ?>
            <p class="muted roster-empty">Ainda não há alunos matriculados.</p>
          <?php else: foreach ($turma['alunos'] as $aluno): ?>
            <div class="roster-person">
              <span class="avatar avatar-small"><?= htmlspecialchars(strtoupper(substr($aluno['nome'], 0, 1)), ENT_QUOTES, 'UTF-8') ?></span>
              <span><strong><?= htmlspecialchars($aluno['nome'], ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars($aluno['email'], ENT_QUOTES, 'UTF-8') ?></small></span>
            </div>
          <?php endforeach; endif; ?>
        </div>
      </section>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
