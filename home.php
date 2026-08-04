<?php
require_once 'includes/auth.php';
requireLogin();

$db = getDB();

$search = trim($_GET['q']     ?? '');
$genre  = trim($_GET['genre'] ?? '');

$where  = [];
$params = [];
if ($search !== '') {
    $where[]  = "(title LIKE ? OR author LIKE ? OR description LIKE ?)";
    $like     = "%$search%";
    $params[] = $like; $params[] = $like; $params[] = $like;
}
if ($genre !== '') {
    $where[]  = "genre = ?";
    $params[] = $genre;
}
$whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$stmt = $db->prepare("
    SELECT b.*,
           COALESCE(AVG(c.rating), 0) AS avg_rating,
           COUNT(c.id) AS review_count
    FROM books b
    LEFT JOIN comments c ON c.book_id = b.id
    $whereSQL
    GROUP BY b.id
    ORDER BY b.featured DESC, b.created_at DESC
");
$stmt->execute($params);
$books = $stmt->fetchAll();

$genres = $db->query("SELECT DISTINCT genre FROM books ORDER BY genre")->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Biblioteca — <?= SITE_NAME ?></title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<script>(function(){var t=localStorage.getItem('ml-theme')||'dark';document.documentElement.setAttribute('data-theme',t);})();</script>

<?php require_once 'includes/navbar.php'; includeNavbar('home', false); ?>

<main class="container">

  <?php if (isset($_GET['welcome'])): ?>
    <div class="alert alert-success mt-2">
      <?= isset($_GET['new']) ? '🎉 ¡Bienvenido/a! Tu cuenta fue creada.' : '📖 ¡Bienvenido/a de nuevo, ' . htmlspecialchars($_SESSION['username']) . '!' ?>
    </div>
  <?php endif; ?>
  <?php if (isset($_GET['msg']) && $_GET['msg'] === 'no_permission'): ?>
    <div class="alert alert-error mt-2">No tenés permisos para acceder a esa sección.</div>
  <?php endif; ?>

  <div class="page-hero">
    <h1><em>La</em> Biblioteca</h1>
    <p>✦ <?= count($books) ?> título<?= count($books) != 1 ? 's' : '' ?> disponible<?= count($books) != 1 ? 's' : '' ?> ✦</p>
  </div>

  <!-- Búsqueda -->
  <form method="GET" action="home.php">
    <div class="search-wrap">
      <div class="search-bar">
        <input type="text" name="q" placeholder="🔍 Buscar por título, autor o descripción..."
               value="<?= htmlspecialchars($search) ?>" autocomplete="off">
        <button type="submit">Buscar</button>
      </div>
    </div>

    <?php if ($genres): ?>
    <div class="genre-filters">
      <a href="home.php" class="genre-pill <?= $genre === '' ? 'active' : '' ?>">Todos</a>
      <?php foreach ($genres as $g): ?>
        <a href="home.php?genre=<?= urlencode($g) ?><?= $search ? '&q='.urlencode($search) : '' ?>"
           class="genre-pill <?= $genre === $g ? 'active' : '' ?>">
          <?= htmlspecialchars($g) ?>
        </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </form>

  <?php if ($search !== '' || $genre !== ''): ?>
    <div class="section-divider">
      Resultados<?php if($search): ?> para "<?= htmlspecialchars($search) ?>"<?php endif; ?>
      <?php if($genre): ?> — <?= htmlspecialchars($genre) ?><?php endif; ?>
    </div>
  <?php endif; ?>

  <!-- Grid libros -->
  <?php if (empty($books)): ?>
    <div class="empty-state">
      <div class="empty-icon">📭</div>
      <p>No se encontraron libros con esos criterios.</p>
      <a href="home.php" class="btn btn-ghost btn-sm">Ver todos los libros</a>
    </div>
  <?php else: ?>
    <div class="books-grid">
      <?php foreach ($books as $book): ?>
        <a href="book.php?id=<?= $book['id'] ?>" class="book-card">
          <?php if ($book['featured']): ?>
            <span class="badge-featured">★ Destacado</span>
          <?php endif; ?>

          <?php if ($book['cover_url']): ?>
            <img class="book-cover"
                 src="<?= htmlspecialchars($book['cover_url']) ?>"
                 alt="<?= htmlspecialchars($book['title']) ?>"
                 loading="lazy"
                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
            <div class="book-cover-ph" style="display:none">📖</div>
          <?php else: ?>
            <div class="book-cover-ph">📖</div>
          <?php endif; ?>

          <div class="book-info">
            <div class="book-title"><?= htmlspecialchars($book['title']) ?></div>
            <div class="book-author"><?= htmlspecialchars($book['author']) ?></div>
            <span class="book-genre"><?= htmlspecialchars($book['genre']) ?></span>
            <div class="book-stars">
              <?php $avg = round($book['avg_rating']); for ($i=1;$i<=5;$i++): ?>
                <span class="star <?= $i<=$avg?'on':'' ?>">★</span>
              <?php endfor; ?>
              <span class="stars-count"><?= $book['review_count'] ?></span>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

</main>

<footer>
  <p><?= SITE_NAME ?> &copy; <?= date('Y') ?> · Desarrollado para <a href="#">Aeofree</a></p>
</footer>

</body>
</html>
