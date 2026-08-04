<?php
function adminNavbar() {
    $siteName = defined('SITE_NAME') ? SITE_NAME : 'Mercado de Libros';
    $username = $_SESSION['username'] ?? 'Admin';
?>
<nav class="navbar">
  <a href="../home.php" class="navbar-brand">
    <span class="brand-icon">📚</span>
    <span><?= htmlspecialchars($siteName) ?></span>
    <span style="font-size:0.7rem;opacity:0.5;font-style:normal;font-weight:400;margin-left:0.3rem">/ Admin</span>
  </a>

  <div class="navbar-actions" style="margin-left:auto">
    <button class="theme-toggle" id="themeBtn" title="Cambiar tema">
      <span id="themeIcon">☀️</span>
    </button>
    <div class="user-chip">
      <span>⚙</span>
      <span><?= htmlspecialchars($username) ?></span>
    </div>
    <a href="../logout.php" class="btn btn-ghost btn-sm">Salir</a>
  </div>
</nav>
<script>
(function(){
  var btn=document.getElementById('themeBtn'),icon=document.getElementById('themeIcon');
  function applyTheme(t){document.documentElement.setAttribute('data-theme',t);icon.textContent=t==='light'?'🌙':'☀️';}
  var saved=localStorage.getItem('ml-theme')||'dark';applyTheme(saved);
  btn.addEventListener('click',function(){
    var c=document.documentElement.getAttribute('data-theme')||'dark';
    var n=c==='dark'?'light':'dark';localStorage.setItem('ml-theme',n);applyTheme(n);
  });
})();
</script>
<?php
}
?>
