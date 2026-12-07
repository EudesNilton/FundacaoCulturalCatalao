<?php
$user = $_SESSION['user'] ?? null;
$flash = \App\Controller\BaseController::consumeFlash();
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$escape = static function ($value): string {
  return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$userInitial = preg_match('/^./us', $user['nome'] ?? '', $initialMatch) ? $initialMatch[0] : 'U';
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $escape($pageTitle ?? 'Sistema FCC') ?> | Fundação Cultural de Catalão</title>
  <link rel="stylesheet" href="/View/assets/app.css">
</head>
<body class="<?= $user ? 'app-body' : 'public-body' ?>">
<?php if ($user): ?>
  <div class="app-shell">
    <aside class="sidebar">
      <a class="brand" href="/">
        <span class="brand-mark">FC</span>
        <span><strong>FCC</strong><small>Gestão Cultural</small></span>
      </a>
      <div class="sidebar-label">ÁREA DE TRABALHO</div>
      <nav class="side-nav">
        <?php if ($user['role'] === 'secretaria'): ?>
          <a class="<?= $currentPath === '/secretaria' ? 'active' : '' ?>" href="/secretaria"><span>▦</span> Visão geral</a>
          <a class="<?= $currentPath === '/secretaria/alunos' ? 'active' : '' ?>" href="/secretaria/alunos"><span>♧</span> Alunos</a>
          <a class="<?= $currentPath === '/secretaria/matriculas' ? 'active' : '' ?>" href="/secretaria/matriculas"><span>▤</span> Matrículas</a>
        <?php else: ?>
          <a class="<?= $currentPath === '/professor' ? 'active' : '' ?>" href="/professor"><span>▦</span> Minhas turmas</a>
        <?php endif; ?>
      </nav>
      <div class="sidebar-bottom">
        <div class="sidebar-user">
          <span class="avatar"><?= $escape($userInitial) ?></span>
          <span><strong><?= $escape($user['nome']) ?></strong><small><?= $user['role'] === 'secretaria' ? 'Secretaria' : 'Professor(a)' ?></small></span>
        </div>
        <form action="/sair" method="post">
          <?= \App\Controller\BaseController::csrfFieldForLayout() ?>
          <button class="sign-out" type="submit"><span>↪</span> Sair do sistema</button>
        </form>
      </div>
    </aside>
    <div class="workspace">
      <header class="topbar">
        <div class="breadcrumbs">Fundação Cultural <span>/</span> <?= $escape($pageTitle ?? 'Sistema') ?></div>
        <div class="topbar-right"><span class="status-dot"></span> Sistema operacional</div>
      </header>
      <main class="main-content">
        <?php if ($flash): ?>
          <div class="notice notice-<?= $escape($flash['type']) ?>"><?= $escape($flash['message']) ?></div>
        <?php endif; ?>
        <?= $content ?>
      </main>
      <footer class="app-footer">Fundação Cultural de Catalão <span>•</span> Sistema de gestão de cursos</footer>
    </div>
  </div>
<?php else: ?>
  <?php if ($flash): ?>
    <div class="public-notice notice notice-<?= $escape($flash['type']) ?>"><?= $escape($flash['message']) ?></div>
  <?php endif; ?>
  <?= $content ?>
<?php endif; ?>
</body>
</html>
