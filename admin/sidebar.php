<?php
// Admin sidebar include
// Usage: adminSidebar($activePage)  e.g. 'dashboard', 'books', 'comments', 'users'
function adminSidebar($active = 'dashboard') {
    $siteName = defined('SITE_NAME') ? SITE_NAME : 'Mercado de Libros';
?>
<aside class="admin-sidebar">
  <div style="padding:1rem 1.3rem 1rem;border-bottom:1px solid var(--border);margin-bottom:0.5rem">
    <div style="font-family:var(--font-display);font-size:1.05rem;font-style:italic;font-weight:700;color:var(--accent)">
      Panel Admin
    </div>
    <div class="text-sm text-muted mt-1"><?= htmlspecialchars($siteName) ?></div>
  </div>

  <div class="sidebar-section-label">Principal</div>
  <a href="index.php"    class="sidebar-link <?= $active==='dashboard'?'active':'' ?>">
    <span class="sidebar-icon">📊</span> Dashboard
  </a>
  <a href="books.php"    class="sidebar-link <?= $active==='books'?'active':'' ?>">
    <span class="sidebar-icon">📚</span> Libros
  </a>
  <a href="comments.php" class="sidebar-link <?= $active==='comments'?'active':'' ?>">
    <span class="sidebar-icon">💬</span> Reseñas
  </a>
  <a href="users.php"    class="sidebar-link <?= $active==='users'?'active':'' ?>">
    <span class="sidebar-icon">👥</span> Usuarios
  </a>

  <div class="sidebar-section-label">Acciones</div>
  <a href="books.php?action=new" class="sidebar-link">
    <span class="sidebar-icon">➕</span> Agregar Libro
  </a>
  <a href="../home.php" class="sidebar-link">
    <span class="sidebar-icon">👁</span> Ver Sitio
  </a>
  <a href="../logout.php" class="sidebar-link danger">
    <span class="sidebar-icon">⏻</span> Cerrar Sesión
  </a>
</aside>
<?php
}
?>
