<div class="auth-shell">
  <a class="brand auth-brand" href="/">
    <span class="brand-mark">FC</span>
    <span><strong>FCC</strong><small>Gestão Cultural</small></span>
  </a>
  <div class="auth-card">
    <div class="auth-icon">↗</div>
    <div class="eyebrow">ACESSO INTERNO</div>
    <h1>Bem-vindo de volta</h1>
    <p class="muted">Entre com suas credenciais de secretaria ou professor.</p>
    <?php if ($error): ?>
      <div class="notice notice-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <form method="post" action="/login" class="form-stack">
      <?= $csrf ?>
      <label for="email">E-mail</label>
      <input id="email" name="email" type="email" autocomplete="username" maxlength="150" required value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" placeholder="nome@exemplo.com">
      <label for="senha">Senha</label>
      <input id="senha" name="senha" type="password" autocomplete="current-password" required placeholder="Sua senha">
      <button class="button button-primary button-full" type="submit">Entrar no sistema <span aria-hidden="true">→</span></button>
    </form>
    <a class="back-link" href="/">← Voltar ao início</a>
  </div>
  <div class="auth-caption">Fundação Cultural de Catalão <span>•</span> Acesso restrito à equipe</div>
</div>
