<?php
require_once '../includes/auth.php';
requireAdmin();
$db  = getDB();
$msg = '';

if (isset($_GET['toggle_role'])) {
    $uid = (int)$_GET['toggle_role'];
    if ($uid !== (int)$_SESSION['user_id']) {
        $row = $db->prepare("SELECT role FROM users WHERE id=?");
        $row->execute([$uid]); $row = $row->fetch();
        if ($row) {
            $newRole = $row['role'] === 'admin' ? 'user' : 'admin';
            $db->prepare("UPDATE users SET role=? WHERE id=?")->execute([$newRole, $uid]);
        }
    }
    header('Location: users.php?msg=updated'); exit;
}

if (isset($_GET['delete'])) {
    $uid = (int)$_GET['delete'];
    if ($uid !== (int)$_SESSION['user_id']) {
        $db->prepare("DELETE FROM users WHERE id=?")->execute([$uid]);
    }
    header('Location: users.php?msg=deleted'); exit;
}

if (isset($_GET['msg'])) {
    $msgs = ['updated' => 'Rol actualizado.', 'deleted' => 'Usuario eliminado.'];
    $msg  = $msgs[$_GET['msg']] ?? '';
}

$users = $db->query("
    SELECT u.*,
           COUNT(DISTINCT c.id) AS review_count,
           COUNT(DISTINCT r.id) AS saved_count
    FROM users u
    LEFT JOIN comments c     ON c.user_id = u.id
    LEFT JOIN reading_list r ON r.user_id = u.id
    GROUP BY u.id
    ORDER BY u.created_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Usuarios — Admin</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<script>(function(){var t=localStorage.getItem('ml-theme')||'dark';document.documentElement.setAttribute('data-theme',t);})();</script>

<?php require_once 'adminnavbar.php'; adminNavbar(); ?>

<div class="admin-layout">
  <?php require_once 'sidebar.php'; adminSidebar('users'); ?>

  <main class="admin-main">

    <?php if ($msg): ?>
      <div class="alert alert-info"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div class="page-heading">
      <h2>Usuarios <span style="font-size:1rem;font-style:normal;color:var(--text-2)">(<?= count($users) ?>)</span></h2>
    </div>

    <div class="panel">
      <div style="overflow-x:auto">
        <table class="admin-table">
          <thead><tr>
            <th>ID</th><th>Usuario</th><th>Email</th><th>Rol</th>
            <th>Reseñas</th><th>Guardados</th><th>Último login</th><th>Registro</th><th>Acciones</th>
          </tr></thead>
          <tbody>
            <?php foreach ($users as $u): ?>
              <tr>
                <td class="text-muted text-sm">#<?= $u['id'] ?></td>
                <td class="fw-600">
                  <?= htmlspecialchars($u['username']) ?>
                  <?php if ($u['id'] == $_SESSION['user_id']): ?>
                    <span class="text-sm text-accent"> (vos)</span>
                  <?php endif; ?>
                </td>
                <td class="text-muted text-sm"><?= htmlspecialchars($u['email']) ?></td>
                <td><span class="role-badge role-<?= $u['role'] ?>"><?= strtoupper($u['role']) ?></span></td>
                <td style="text-align:center"><?= $u['review_count'] ?></td>
                <td style="text-align:center"><?= $u['saved_count'] ?></td>
                <td class="text-muted text-sm">
                  <?= $u['last_login'] ? date('d/m/Y', strtotime($u['last_login'])) : '—' ?>
                </td>
                <td class="text-muted text-sm"><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                <td>
                  <?php if ($u['id'] != $_SESSION['user_id']): ?>
                    <div class="flex items-center gap-2">
                      <a href="users.php?toggle_role=<?= $u['id'] ?>"
                         class="btn btn-ghost btn-xs"
                         onclick="return confirm('¿Cambiar el rol de <?= htmlspecialchars($u['username']) ?>?')">
                        <?= $u['role']==='admin' ? '↓ Quitar Admin' : '↑ Hacer Admin' ?>
                      </a>
                      <a href="users.php?delete=<?= $u['id'] ?>"
                         class="btn btn-danger btn-xs"
                         onclick="return confirm('¿Eliminar a <?= htmlspecialchars($u['username']) ?>? Esta acción es irreversible.')">
                        🗑
                      </a>
                    </div>
                  <?php else: ?>
                    <span class="text-muted text-sm">—</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

  </main>
</div>

</body>
</html>
