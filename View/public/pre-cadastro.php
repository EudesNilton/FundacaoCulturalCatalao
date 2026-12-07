<div class="public-shell">
  <header class="public-header">
    <a class="brand public-brand" href="/">
      <span class="brand-mark">FC</span>
      <span><strong>Fundação Cultural</strong><small>Prefeitura de Catalão</small></span>
    </a>
    <a class="back-link" href="/">← Voltar ao início</a>
  </header>
  <main class="form-page">
    <div class="form-intro">
      <div class="eyebrow"><span class="eyebrow-line"></span> PRÉ-CADASTRO DE ALUNO</div>
      <h1>Vamos começar<br>com seus <em>dados.</em></h1>
      <p>Preencha as informações principais. A secretaria da Fundação Cultural entrará em contato para orientar sua matrícula.</p>
      <div class="form-step"><span>01</span><span class="step-line"></span><span>02</span><small>Seus dados</small><small>Escolha da turma</small></div>
    </div>
    <section class="form-card">
      <h2>Informações pessoais</h2>
      <p class="muted">Os campos com <span class="required">*</span> são obrigatórios.</p>
      <?php if ($errors): ?>
        <div class="notice notice-error">
          <strong>Verifique as informações:</strong>
          <ul><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul>
        </div>
      <?php endif; ?>
      <form method="post" action="/pre-cadastro" class="form-stack">
        <?= $csrf ?>
        <div class="form-grid">
          <div class="field">
            <label for="nome">Nome <span class="required">*</span></label>
            <input id="nome" name="nome" type="text" maxlength="100" required autocomplete="given-name" value="<?= htmlspecialchars($values['nome'], ENT_QUOTES, 'UTF-8') ?>" placeholder="Seu nome">
          </div>
          <div class="field">
            <label for="sobrenome">Sobrenome <span class="required">*</span></label>
            <input id="sobrenome" name="sobrenome" type="text" maxlength="100" required autocomplete="family-name" value="<?= htmlspecialchars($values['sobrenome'], ENT_QUOTES, 'UTF-8') ?>" placeholder="Seu sobrenome">
          </div>
          <div class="field">
            <label for="email">E-mail <span class="required">*</span></label>
            <input id="email" name="email" type="email" maxlength="150" required autocomplete="email" value="<?= htmlspecialchars($values['email'], ENT_QUOTES, 'UTF-8') ?>" placeholder="voce@exemplo.com">
          </div>
          <div class="field">
            <label for="telefone">Telefone</label>
            <input id="telefone" name="telefone" type="tel" maxlength="20" autocomplete="tel" value="<?= htmlspecialchars($values['telefone'], ENT_QUOTES, 'UTF-8') ?>" placeholder="(64) 99999-9999">
          </div>
          <div class="field">
            <label for="data_nascimento">Data de nascimento</label>
            <input id="data_nascimento" name="data_nascimento" type="date" value="<?= htmlspecialchars($values['data_nascimento'], ENT_QUOTES, 'UTF-8') ?>">
          </div>
        </div>
        <div class="privacy-note"><span>✓</span> Seus dados serão usados somente para o atendimento e a gestão das atividades da Fundação Cultural.</div>
        <button class="button button-primary button-full" type="submit">Enviar pré-cadastro <span aria-hidden="true">→</span></button>
      </form>
    </section>
  </main>
  <footer class="public-footer"><span>Fundação Cultural de Catalão</span><span>Educação artística para todos</span></footer>
</div>
