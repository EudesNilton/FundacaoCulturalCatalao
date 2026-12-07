<div class="page-heading">
  <div><div class="eyebrow">GESTÃO DE MATRÍCULAS</div><h1>Escolher turma</h1><p>Confirme o vínculo do aluno com uma turma disponível.</p></div>
  <a class="button button-outline" href="/secretaria/alunos">← Voltar aos alunos</a>
</div>
<div class="enrollment-layout">
  <section class="content-card student-summary">
    <div class="summary-label">ALUNO SELECIONADO</div>
    <div class="student-avatar"><?= htmlspecialchars(strtoupper(substr($aluno['nome'], 0, 1)), ENT_QUOTES, 'UTF-8') ?></div>
    <h2><?= htmlspecialchars($aluno['nome'] . ' ' . $aluno['sobrenome'], ENT_QUOTES, 'UTF-8') ?></h2>
    <p><?= htmlspecialchars($aluno['email'], ENT_QUOTES, 'UTF-8') ?></p>
    <div class="summary-divider"></div>
    <div class="summary-fact"><span>Telefone</span><strong><?= htmlspecialchars($aluno['telefone'] ?: 'Não informado', ENT_QUOTES, 'UTF-8') ?></strong></div>
    <div class="summary-fact"><span>Data de nascimento</span><strong><?= htmlspecialchars($aluno['data_nascimento'] ?: 'Não informada', ENT_QUOTES, 'UTF-8') ?></strong></div>
  </section>
  <section class="content-card enrollment-card">
    <div class="section-heading"><div><h2>Turmas com vagas</h2><p>Turmas dos cursos em que este aluno ainda não está matriculado.</p></div></div>
    <?php if ($error): ?><div class="notice notice-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
    <?php if (!$turmas): ?>
      <div class="empty-state"><span class="empty-icon">◷</span><strong>Nenhuma turma disponível</strong><p>Não há vagas ou o aluno já está matriculado em todos os cursos disponíveis.</p></div>
    <?php else: ?>
      <form method="post" action="/secretaria/matricular" class="form-stack">
        <?= $csrf ?>
        <input type="hidden" name="id_aluno" value="<?= (int) $aluno['id_aluno'] ?>">
        <div class="field">
          <label for="id_turma">Curso e turma <span class="required">*</span></label>
          <select id="id_turma" name="id_turma" required>
            <option value="">Selecione uma turma</option>
            <?php foreach ($turmas as $turma): ?>
              <option value="<?= (int) $turma['id_turma'] ?>"><?= htmlspecialchars($turma['curso'] . ' — ' . $turma['turma'] . ($turma['periodo'] ? ' · ' . $turma['periodo'] : '') . ' · ' . ((int) $turma['quantidade_vagas'] - (int) $turma['matriculados']) . ' vaga(s)', ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="privacy-note"><span>✓</span> Ao confirmar, a vaga será reservada e a matrícula ficará ativa para o professor responsável pela turma.</div>
        <button class="button button-primary" type="submit">Confirmar matrícula <span aria-hidden="true">→</span></button>
      </form>
    <?php endif; ?>
  </section>
</div>
