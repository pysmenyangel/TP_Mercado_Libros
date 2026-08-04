<?php
require_once '../includes/auth.php';
requireAdmin();
$db = getDB();

$stats = [
    'books'    => $db->query("SELECT COUNT(*) FROM books")->fetchColumn(),
    'users'    => $db->query("SELECT COUNT(*) FROM users WHERE role='user'")->fetchColumn(),
    'comments' => $db->query("SELECT COUNT(*) FROM comments")->fetchColumn(),
    'saved'    => $db->query("SELECT COUNT(*) FROM reading_list")->fetchColumn(),
];

$recentComments = $db->query("
    SELECT c.*, u.username, b.title AS book_title
    FROM comments c
    JOIN users u ON u.id=c.user_id
    JOIN books b ON b.id=c.book_id
    ORDER BY c.created_at DESC LIMIT 6
")->fetchAll();

$recentUsers = $db->query("SELECT * FROM users ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Panel Admin — <?= SITE_NAME ?></title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<script>(function(){var t=localStorage.getItem('ml-theme')||'dark';document.documentElement.setAttribute('data-theme',t);})();</script>

<?php require_once 'adminnavbar.php'; adminNavbar(); ?>

<div class="admin-layout">
  <?php require_once 'sidebar.php'; adminSidebar('dashboard'); ?>

  <main class="admin-main">

    <div class="page-heading">
      <div>
        <h2>Dashboard</h2>
        <p class="text-sm text-muted mt-1">Bienvenido, <strong class="text-accent"><?= htmlspecialchars($_SESSION['username']) ?></strong> · <?= date('d \d\e F \d\e Y') ?></p>
      </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon">📚</div>
        <div class="stat-num"><?= $stats['books'] ?></div>
        <div class="stat-label">Libros</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">👥</div>
        <div class="stat-num"><?= $stats['users'] ?></div>
        <div class="stat-label">Usuarios</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">💬</div>
        <div class="stat-num"><?= $stats['comments'] ?></div>
        <div class="stat-label">Reseñas</div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">🔖</div>
        <div class="stat-num"><?= $stats['saved'] ?></div>
        <div class="stat-label">En listas</div>
      </div>
    </div>

    <!-- Últimas reseñas -->
    <div class="panel">
      <div class="panel-header">
        <span class="panel-title">Últimas Reseñas</span>
        <a href="comments.php" class="btn btn-ghost btn-xs">Ver todas</a>
      </div>
      <table class="admin-table">
        <thead><tr>
          <th>Usuario</th><th>Libro</th><th>Puntuación</th><th>Fecha</th>
        </tr></thead>
        <tbody>
          <?php if (empty($recentComments)): ?>
            <tr><td colspan="4" style="text-align:center;color:var(--text-3);padding:2rem">No hay reseñas aún</td></tr>
          <?php endif; ?>
          <?php foreach ($recentComments as $c): ?>
            <tr>
              <td style="font-weight:600;color:var(--accent)"><?= htmlspecialchars($c['username']) ?></td>
              <td style="font-family:var(--font-display);font-style:italic"><?= htmlspecialchars($c['book_title']) ?></td>
              <td>
                <?php for($i=1;$i<=5;$i++): ?>
                  <span style="color:<?= $i<=$c['rating']?'var(--star)':'var(--border)' ?>">★</span>
                <?php endfor; ?>
              </td>
              <td class="text-muted text-sm"><?= date('d/m/Y', strtotime($c['created_at'])) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Últimos usuarios -->
    <div class="panel">
      <div class="panel-header">
        <span class="panel-title">Usuarios Recientes</span>
        <a href="users.php" class="btn btn-ghost btn-xs">Ver todos</a>
      </div>
      <table class="admin-table">
        <thead><tr>
          <th>Usuario</th><th>Email</th><th>Rol</th><th>Registro</th>
        </tr></thead>
        <tbody>
          <?php foreach ($recentUsers as $u): ?>
            <tr>
              <td class="fw-600"><?= htmlspecialchars($u['username']) ?></td>
              <td class="text-muted text-sm"><?= htmlspecialchars($u['email']) ?></td>
              <td><span class="role-badge role-<?= $u['role'] ?>"><?= strtoupper($u['role']) ?></span></td>
              <td class="text-muted text-sm"><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

  </main>
</div>

</body>
</html>
