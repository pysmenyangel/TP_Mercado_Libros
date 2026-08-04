<?php
// ── INCLUDE: navbar ──────────────────────────────────────
// Uso: includeNavbar($activePage, $isAdmin, $isSubfolder)
// $activePage: 'home', 'admin', etc.
// $isSubfolder: true si estamos en /admin/
function includeNavbar($activePage = 'home', $isSubfolder = false) {
    $base = $isSubfolder ? '../' : '';
    $siteName = defined('SITE_NAME') ? SITE_NAME : 'Mercado de Libros';
    $username = $_SESSION['username'] ?? '';
    $admin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
    ?>
<nav class="navbar">
  <a href="<?= $base ?>home.php" class="navbar-brand">
    <span class="brand-icon">📚</span>
    <span><?= htmlspecialchars($siteName) ?></span>
  </a>

  <ul class="navbar-links">
    <li><a href="<?= $base ?>home.php" <?= $activePage==='home'?'class="active"':'' ?>>Biblioteca</a></li>
    <?php if ($admin): ?>
      <li><a href="<?= $base ?>admin/index.php" <?= $activePage==='admin'?'class="active"':'' ?> style="color:var(--accent)">⚙ Admin</a></li>
    <?php endif; ?>
  </ul>

  <div class="navbar-actions">
    <!-- Toggle de tema -->
    <button class="theme-toggle" id="themeBtn" title="Cambiar tema" aria-label="Cambiar tema">
      <span id="themeIcon">☀️</span>
    </button>

    <?php if ($username): ?>
      <div class="user-chip">
        <span>👤</span>
        <span><?= htmlspecialchars($username) ?></span>
      </div>
      <a href="<?= $base ?>logout.php" class="btn btn-ghost btn-sm">Salir</a>
    <?php endif; ?>
  </div>
</nav>

<script>
(function(){
  var btn = document.getElementById('themeBtn');
  var icon = document.getElementById('themeIcon');
  function applyTheme(t){
    document.documentElement.setAttribute('data-theme', t);
    icon.textContent = t === 'light' ? '🌙' : '☀️';
  }
  var saved = localStorage.getItem('ml-theme') || 'dark';
  applyTheme(saved);
  btn.addEventListener('click', function(){
    var cur = document.documentElement.getAttribute('data-theme') || 'dark';
    var next = cur === 'dark' ? 'light' : 'dark';
    localStorage.setItem('ml-theme', next);
    applyTheme(next);
  });
})();
</script>
    <?php
}
?>
