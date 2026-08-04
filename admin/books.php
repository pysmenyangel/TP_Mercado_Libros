<?php
require_once '../includes/auth.php';
requireAdmin();
$db = getDB();
$msg = $msgType = '';

// Eliminar
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $db->prepare("DELETE FROM books WHERE id=?")->execute([$id]);
    header('Location: books.php?saved=deleted'); exit;
}

// Guardar (nuevo o editar)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id          = (int)($_POST['id'] ?? 0);
    $title       = trim($_POST['title']       ?? '');
    $author      = trim($_POST['author']      ?? '');
    $genre       = trim($_POST['genre']       ?? 'General');
    $year        = (int)($_POST['year']       ?? 0) ?: null;
    $pages       = (int)($_POST['pages']      ?? 0) ?: null;
    $language    = trim($_POST['language']    ?? 'Español');
    $description = trim($_POST['description'] ?? '');
    $cover_url   = trim($_POST['cover_url']   ?? '');
    $pdf_url     = trim($_POST['pdf_url']     ?? '');
    $featured    = isset($_POST['featured']) ? 1 : 0;

    if (empty($title) || empty($author)) {
        $msg = 'El título y el autor son obligatorios.'; $msgType = 'error';
    } else {
        if ($id > 0) {
            $db->prepare("UPDATE books SET title=?,author=?,genre=?,year=?,pages=?,language=?,description=?,cover_url=?,pdf_url=?,featured=? WHERE id=?")
               ->execute([$title,$author,$genre,$year,$pages,$language,$description,$cover_url,$pdf_url,$featured,$id]);
        } else {
            $db->prepare("INSERT INTO books (title,author,genre,year,pages,language,description,cover_url,pdf_url,featured,added_by) VALUES (?,?,?,?,?,?,?,?,?,?,?)")
               ->execute([$title,$author,$genre,$year,$pages,$language,$description,$cover_url,$pdf_url,$featured,$_SESSION['user_id']]);
        }
        header('Location: books.php?saved=1'); exit;
    }
}

// Editar
$editBook = null;
if (isset($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM books WHERE id=?");
    $stmt->execute([(int)$_GET['edit']]);
    $editBook = $stmt->fetch();
}

if (isset($_GET['saved'])) {
    $msg = $_GET['saved'] === 'deleted' ? '🗑 Libro eliminado.' : '✅ Cambios guardados correctamente.';
}

$books = $db->query("
    SELECT b.*, COALESCE(AVG(c.rating),0) AS avg_rating
    FROM books b LEFT JOIN comments c ON c.book_id=b.id
    GROUP BY b.id ORDER BY b.created_at DESC
")->fetchAll();

$isNew     = isset($_GET['action']) && $_GET['action'] === 'new';
$showForm  = $editBook !== null || $isNew;
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Gestionar Libros — Admin</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<script>(function(){var t=localStorage.getItem('ml-theme')||'dark';document.documentElement.setAttribute('data-theme',t);})();</script>

<?php require_once 'adminnavbar.php'; adminNavbar(); ?>

<div class="admin-layout">
  <?php require_once 'sidebar.php'; adminSidebar('books'); ?>

  <main class="admin-main">

    <?php if ($msg): ?>
      <div class="alert alert-<?= $msgType==='error'?'error':'success' ?>"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <!-- FORMULARIO agregar / editar -->
    <?php if ($showForm): ?>
    <div class="panel">
      <div class="panel-header">
        <span class="panel-title">
          <?= $editBook ? '✏️ Editar: ' . htmlspecialchars($editBook['title']) : '➕ Agregar Nuevo Libro' ?>
        </span>
        <a href="books.php" class="btn btn-ghost btn-sm">Cancelar</a>
      </div>
      <div class="panel-body">
        <form method="POST" action="books.php">
          <input type="hidden" name="id" value="<?= $editBook['id'] ?? 0 ?>">
          <div class="form-grid-2">
            <div class="form-group">
              <label class="form-label">Título *</label>
              <input class="form-input" type="text" name="title" required
                     value="<?= htmlspecialchars($editBook['title'] ?? '') ?>" placeholder="Título del libro">
            </div>
            <div class="form-group">
              <label class="form-label">Autor *</label>
              <input class="form-input" type="text" name="author" required
                     value="<?= htmlspecialchars($editBook['author'] ?? '') ?>" placeholder="Nombre del autor">
            </div>
            <div class="form-group">
              <label class="form-label">Género</label>
              <input class="form-input" type="text" name="genre"
                     value="<?= htmlspecialchars($editBook['genre'] ?? 'General') ?>" placeholder="Novela, Ciencia Ficción...">
            </div>
            <div class="form-group">
              <label class="form-label">Año de publicación</label>
              <input class="form-input" type="number" name="year"
                     min="1" max="<?= date('Y') ?>"
                     value="<?= $editBook['year'] ?? '' ?>" placeholder="Ej: 1984">
            </div>
            <div class="form-group">
              <label class="form-label">Número de páginas</label>
              <input class="form-input" type="number" name="pages"
                     min="1" value="<?= $editBook['pages'] ?? '' ?>" placeholder="300">
            </div>
            <div class="form-group">
              <label class="form-label">Idioma</label>
              <input class="form-input" type="text" name="language"
                     value="<?= htmlspecialchars($editBook['language'] ?? 'Español') ?>">
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Sinopsis / Descripción</label>
            <textarea class="form-textarea" name="description" rows="4"
                      placeholder="Escribí una sinopsis del libro..."><?= htmlspecialchars($editBook['description'] ?? '') ?></textarea>
          </div>

          <div class="form-grid-2">
            <div class="form-group">
              <label class="form-label">URL de portada (imagen)</label>
              <input class="form-input" type="url" name="cover_url"
                     value="<?= htmlspecialchars($editBook['cover_url'] ?? '') ?>" placeholder="https://...">
              <p class="text-sm text-muted mt-1">Podés usar covers.openlibrary.org</p>
            </div>
            <div class="form-group">
              <label class="form-label">URL del PDF (opcional)</label>
              <input class="form-input" type="url" name="pdf_url"
                     value="<?= htmlspecialchars($editBook['pdf_url'] ?? '') ?>" placeholder="https://...">
            </div>
          </div>

          <div class="form-check mb-2">
            <input type="checkbox" name="featured" id="feat" value="1"
                   <?= ($editBook['featured'] ?? 0) ? 'checked' : '' ?>>
            <label for="feat">⭐ Marcar como libro destacado (aparece primero en la portada)</label>
          </div>

          <div class="flex items-center gap-2">
            <button type="submit" class="btn btn-primary btn-sm">
              <?= $editBook ? '💾 Guardar cambios' : '➕ Agregar libro' ?>
            </button>
            <a href="books.php" class="btn btn-ghost btn-sm">Cancelar</a>
          </div>
        </form>
      </div>
    </div>
    <?php endif; ?>

    <!-- LISTA DE LIBROS -->
    <div class="panel">
      <div class="panel-header">
        <span class="panel-title">Biblioteca (<?= count($books) ?> libros)</span>
        <?php if (!$showForm): ?>
          <a href="books.php?action=new" class="btn btn-primary btn-sm">➕ Agregar libro</a>
        <?php endif; ?>
      </div>
      <div style="overflow-x:auto">
        <table class="admin-table">
          <thead><tr>
            <th>Portada</th><th>Título</th><th>Autor</th><th>Género</th>
            <th>⭐</th><th>Dest.</th><th>Acciones</th>
          </tr></thead>
          <tbody>
            <?php foreach ($books as $b): ?>
              <tr>
                <td>
                  <?php if ($b['cover_url']): ?>
                    <img src="<?= htmlspecialchars($b['cover_url']) ?>" alt=""
                         style="width:38px;height:54px;object-fit:cover;border-radius:4px">
                  <?php else: ?>
                    <span style="font-size:1.4rem">📖</span>
                  <?php endif; ?>
                </td>
                <td style="font-family:var(--font-display);font-style:italic;font-weight:600">
                  <?= htmlspecialchars($b['title']) ?>
                </td>
                <td class="text-muted text-sm"><?= htmlspecialchars($b['author']) ?></td>
                <td><span class="book-genre"><?= htmlspecialchars($b['genre']) ?></span></td>
                <td class="text-accent" style="font-weight:700"><?= number_format($b['avg_rating'],1) ?></td>
                <td style="text-align:center"><?= $b['featured'] ? '⭐' : '—' ?></td>
                <td>
                  <div class="flex items-center gap-2">
                    <a href="../book.php?id=<?= $b['id'] ?>" class="btn btn-ghost btn-xs" title="Ver">👁</a>
                    <a href="books.php?edit=<?= $b['id'] ?>" class="btn btn-ghost btn-xs" title="Editar">✏️</a>
                    <a href="books.php?delete=<?= $b['id'] ?>"
                       class="btn btn-danger btn-xs" title="Eliminar"
                       onclick="return confirm('¿Eliminar este libro? Se borrarán también sus reseñas.')">
                      🗑
                    </a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($books)): ?>
              <tr><td colspan="7" style="text-align:center;color:var(--text-3);padding:2rem">
                No hay libros aún. <a href="books.php?action=new" class="text-accent">Agregar el primero</a>
              </td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

  </main>
</div>

</body>
</html>
