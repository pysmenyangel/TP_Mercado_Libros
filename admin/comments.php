<?php
require_once '../includes/auth.php';
requireAdmin();
$db  = getDB();
$msg = '';

if (isset($_GET['delete'])) {
    $db->prepare("DELETE FROM comments WHERE id=?")->execute([(int)$_GET['delete']]);
    header('Location: comments.php?msg=deleted'); exit;
}
if (isset($_GET['msg']) && $_GET['msg'] === 'deleted')
    $msg = '🗑 Reseña eliminada correctamente.';

$filterBook = (int)($_GET['book'] ?? 0);
$where  = []; $params = [];
if ($filterBook) { $where[] = 'c.book_id = ?'; $params[] = $filterBook; }
$whereSQL = $where ? 'WHERE '.implode(' AND ',$where) : '';

$stmt = $db->prepare("
    SELECT c.*, u.username, b.title AS book_title
    FROM comments c
    JOIN users u ON u.id=c.user_id
    JOIN books  b ON b.id=c.book_id
    $whereSQL
    ORDER BY c.created_at DESC
");
$stmt->execute($params);
$comments = $stmt->fetchAll();

$books = $db->query("SELECT id, title FROM books ORDER BY title")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Reseñas — Admin</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<script>(function(){var t=localStorage.getItem('ml-theme')||'dark';document.documentElement.setAttribute('data-theme',t);})();</script>

<?php require_once 'adminnavbar.php'; adminNavbar(); ?>

<div class="admin-layout">
  <?php require_once 'sidebar.php'; adminSidebar('comments'); ?>

  <main class="admin-main">

    <?php if ($msg): ?>
      <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <div class="page-heading">
      <h2>Reseñas <span style="font-size:1rem;font-style:normal;color:var(--text-2)">(<?= count($comments) ?>)</span></h2>
      <!-- Filtro -->
      <form method="GET" class="flex items-center gap-2">
        <select name="book" class="form-input" style="width:auto;font-size:0.85rem">
          <option value="">— Todos los libros —</option>
          <?php foreach ($books as $b): ?>
            <option value="<?= $b['id'] ?>" <?= $filterBook==$b['id']?'selected':'' ?>>
              <?= htmlspecialchars($b['title']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-ghost btn-sm">Filtrar</button>
        <?php if ($filterBook): ?>
          <a href="comments.php" class="btn btn-ghost btn-sm">Limpiar</a>
        <?php endif; ?>
      </form>
    </div>

    <div class="panel">
      <div style="overflow-x:auto">
        <table class="admin-table">
          <thead><tr>
            <th>Usuario</th><th>Libro</th><th>Puntuación</th>
            <th>Comentario</th><th>Fecha</th><th>Acción</th>
          </tr></thead>
          <tbody>
            <?php if (empty($comments)): ?>
              <tr><td colspan="6" style="text-align:center;color:var(--text-3);padding:2rem">No hay reseñas.</td></tr>
            <?php endif; ?>
            <?php foreach ($comments as $c): ?>
              <tr>
                <td style="font-weight:600;color:var(--accent)"><?= htmlspecialchars($c['username']) ?></td>
                <td style="font-family:var(--font-display);font-style:italic;font-size:0.88rem">
                  <?= htmlspecialchars($c['book_title']) ?>
                </td>
                <td>
                  <?php for($i=1;$i<=5;$i++): ?>
                    <span style="color:<?= $i<=$c['rating']?'var(--star)':'var(--border)' ?>">★</span>
                  <?php endfor; ?>
                </td>
                <td style="max-width:300px;font-size:0.85rem;opacity:0.85">
                  <?= htmlspecialchars(mb_substr($c['comment'],0,120)) ?><?= mb_strlen($c['comment'])>120?'…':'' ?>
                </td>
                <td class="text-muted text-sm">
                  <?= date('d/m/Y H:i', strtotime($c['created_at'])) ?>
                </td>
                <td>
                  <a href="comments.php?delete=<?= $c['id'] ?>"
                     class="btn btn-danger btn-xs"
                     onclick="return confirm('¿Eliminar esta reseña?')">
                    🗑 Eliminar
                  </a>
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
