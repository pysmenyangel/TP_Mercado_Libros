<?php
require_once 'includes/auth.php';
requireLogin();

$db = getDB();
$bookId = (int)($_GET['id'] ?? 0);
if (!$bookId) { header('Location: home.php'); exit; }

$stmt = $db->prepare("
    SELECT b.*, COALESCE(AVG(c.rating),0) AS avg_rating, COUNT(c.id) AS review_count
    FROM books b LEFT JOIN comments c ON c.book_id=b.id
    WHERE b.id=? GROUP BY b.id
");
$stmt->execute([$bookId]);
$book = $stmt->fetch();
if (!$book) { header('Location: home.php'); exit; }

// Mi comentario
$stmtMine = $db->prepare("SELECT * FROM comments WHERE book_id=? AND user_id=?");
$stmtMine->execute([$bookId, $_SESSION['user_id']]);
$myComment = $stmtMine->fetch();

$commentError = '';

// Procesar POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'comment') {
        $rating  = (int)($_POST['rating'] ?? 0);
        $comment = trim($_POST['comment'] ?? '');
        if ($rating < 1 || $rating > 5) {
            $commentError = 'Seleccioná una puntuación entre 1 y 5 estrellas.';
        } elseif (empty($comment)) {
            $commentError = 'Escribí un comentario antes de enviar.';
        } else {
            if ($myComment) {
                $db->prepare("UPDATE comments SET rating=?,comment=?,created_at=NOW() WHERE id=?")
                   ->execute([$rating, $comment, $myComment['id']]);
            } else {
                $db->prepare("INSERT INTO comments (book_id,user_id,rating,comment) VALUES (?,?,?,?)")
                   ->execute([$bookId, $_SESSION['user_id'], $rating, $comment]);
            }
            header("Location: book.php?id=$bookId&reviewed=1"); exit;
        }
    }
    if ($_POST['action'] === 'delete_comment' && $myComment) {
        $db->prepare("DELETE FROM comments WHERE id=? AND user_id=?")
           ->execute([$myComment['id'], $_SESSION['user_id']]);
        header("Location: book.php?id=$bookId"); exit;
    }
    if ($_POST['action'] === 'toggle_list') {
        $chk = $db->prepare("SELECT id FROM reading_list WHERE user_id=? AND book_id=?");
        $chk->execute([$_SESSION['user_id'], $bookId]);
        if ($chk->fetch()) {
            $db->prepare("DELETE FROM reading_list WHERE user_id=? AND book_id=?")->execute([$_SESSION['user_id'], $bookId]);
        } else {
            $db->prepare("INSERT INTO reading_list (user_id,book_id) VALUES (?,?)")->execute([$_SESSION['user_id'], $bookId]);
        }
        header("Location: book.php?id=$bookId"); exit;
    }
}

// Recargar
$stmtMine->execute([$bookId, $_SESSION['user_id']]);
$myComment = $stmtMine->fetch();

$stmtC = $db->prepare("
    SELECT c.*, u.username
    FROM comments c JOIN users u ON u.id=c.user_id
    WHERE c.book_id=? ORDER BY c.created_at DESC
");
$stmtC->execute([$bookId]);
$comments = $stmtC->fetchAll();

$stmtL = $db->prepare("SELECT id FROM reading_list WHERE user_id=? AND book_id=?");
$stmtL->execute([$_SESSION['user_id'], $bookId]);
$inList = (bool)$stmtL->fetch();

$avg = round($book['avg_rating']);
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($book['title']) ?> — <?= SITE_NAME ?></title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<script>(function(){var t=localStorage.getItem('ml-theme')||'dark';document.documentElement.setAttribute('data-theme',t);})();</script>

<?php require_once 'includes/navbar.php'; includeNavbar('home', false); ?>

<main class="container">

  <?php if (isset($_GET['reviewed'])): ?>
    <div class="alert alert-success mt-2">✅ Tu reseña fue guardada correctamente.</div>
  <?php endif; ?>

  <div class="book-detail">

    <!-- SIDEBAR: portada + datos -->
    <aside class="book-sidebar">
      <?php if ($book['cover_url']): ?>
        <img class="book-cover-main"
             src="<?= htmlspecialchars($book['cover_url']) ?>"
             alt="Portada de <?= htmlspecialchars($book['title']) ?>"
             onerror="this.style.display='none'">
      <?php else: ?>
        <div class="book-cover-ph" style="border-radius:var(--radius);font-size:5rem">📖</div>
      <?php endif; ?>

      <!-- Acciones -->
      <div style="display:flex;flex-direction:column;gap:0.6rem;margin-top:1rem">
        <?php if ($book['pdf_url']): ?>
          <a href="<?= htmlspecialchars($book['pdf_url']) ?>" target="_blank" class="btn btn-primary btn-sm">
            📄 Leer / Descargar PDF
          </a>
        <?php endif; ?>
        <form method="POST">
          <input type="hidden" name="action" value="toggle_list">
          <button type="submit" class="btn btn-ghost btn-sm btn-full">
            <?= $inList ? '🔖 Guardado en mi lista' : '+ Guardar en mi lista' ?>
          </button>
        </form>
      </div>

      <!-- Meta info -->
      <div class="book-meta-box">
        <?php if ($book['year']): ?>
          <div class="book-meta-row"><span class="label">📅 Año</span><span class="val"><?= $book['year'] ?></span></div>
        <?php endif; ?>
        <?php if ($book['pages']): ?>
          <div class="book-meta-row"><span class="label">📃 Páginas</span><span class="val"><?= $book['pages'] ?></span></div>
        <?php endif; ?>
        <?php if ($book['language']): ?>
          <div class="book-meta-row"><span class="label">🌍 Idioma</span><span class="val"><?= htmlspecialchars($book['language']) ?></span></div>
        <?php endif; ?>
        <div class="book-meta-row"><span class="label">⭐ Rating</span><span class="val text-accent"><?= number_format($book['avg_rating'],1) ?>/5</span></div>
        <div class="book-meta-row"><span class="label">💬 Reseñas</span><span class="val"><?= $book['review_count'] ?></span></div>
      </div>
    </aside>

    <!-- CONTENIDO PRINCIPAL -->
    <div>
      <div class="detail-genre"><?= htmlspecialchars($book['genre']) ?></div>
      <h1 class="detail-title"><?= htmlspecialchars($book['title']) ?></h1>
      <p class="detail-author">Por <strong><?= htmlspecialchars($book['author']) ?></strong></p>

      <!-- Estrellas promedio -->
      <div class="book-stars" style="font-size:1.3rem;margin-bottom:1.5rem">
        <?php for ($i=1;$i<=5;$i++): ?>
          <span class="star <?= $i<=$avg?'on':'' ?>" style="font-size:1.3rem">★</span>
        <?php endfor; ?>
        <span class="stars-count" style="font-size:0.85rem">
          <?= number_format($book['avg_rating'],1) ?>/5 · <?= $book['review_count'] ?> reseña<?= $book['review_count']!=1?'s':'' ?>
        </span>
      </div>

      <?php if ($book['description']): ?>
        <div class="section-divider">Sinopsis</div>
        <p class="detail-synopsis"><?= nl2br(htmlspecialchars($book['description'])) ?></p>
      <?php endif; ?>

      <!-- ══════ COMENTARIOS ══════ -->
      <div class="comments-section">
        <h2>💬 Reseñas de lectores</h2>

        <?php if (empty($comments)): ?>
          <p class="text-sm text-muted mb-2">Todavía no hay reseñas. ¡Sé el primero en opinar!</p>
        <?php else: ?>
          <?php foreach ($comments as $c): ?>
            <div class="comment-card">
              <div class="comment-header">
                <div>
                  <div class="comment-user">👤 <?= htmlspecialchars($c['username']) ?></div>
                  <div class="book-stars" style="margin-top:4px">
                    <?php for($i=1;$i<=5;$i++): ?>
                      <span class="star <?= $i<=$c['rating']?'on':'' ?>">★</span>
                    <?php endfor; ?>
                  </div>
                </div>
                <span class="comment-date"><?= date('d/m/Y', strtotime($c['created_at'])) ?></span>
              </div>
              <p class="comment-text"><?= nl2br(htmlspecialchars($c['comment'])) ?></p>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>

        <!-- Formulario de reseña -->
        <div class="section-divider"><?= $myComment ? 'Editar mi reseña' : 'Dejar una reseña' ?></div>

        <?php if ($commentError): ?>
          <div class="alert alert-error"><?= htmlspecialchars($commentError) ?></div>
        <?php endif; ?>

        <form method="POST" id="review-form" style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:1.5rem">
          <input type="hidden" name="action" value="comment">

          <div class="form-group">
            <label class="form-label">Tu puntuación</label>
            <div class="rating-input" id="star-picker">
              <?php for($i=1;$i<=5;$i++): ?>
                <span class="rating-star <?= ($myComment && $myComment['rating']>=$i)?'on':'' ?>"
                      data-value="<?= $i ?>" onclick="setRating(<?= $i ?>)"
                      title="<?= $i ?> estrella<?= $i>1?'s':'' ?>">★</span>
              <?php endfor; ?>
            </div>
            <input type="hidden" name="rating" id="rating-value" value="<?= $myComment ? $myComment['rating'] : '' ?>">
          </div>

          <div class="form-group">
            <label class="form-label" for="comment-text">Tu comentario</label>
            <textarea class="form-textarea" id="comment-text" name="comment"
                      rows="4" placeholder="¿Qué te pareció este libro?" required><?= htmlspecialchars($myComment['comment'] ?? '') ?></textarea>
          </div>

          <div class="flex items-center gap-2">
            <button type="submit" class="btn btn-primary btn-sm">
              <?= $myComment ? '✏️ Actualizar reseña' : '✉ Publicar reseña' ?>
            </button>
            <?php if ($myComment): ?>
              <form method="POST" style="display:inline" onsubmit="return confirm('¿Eliminar tu reseña?')">
                <input type="hidden" name="action" value="delete_comment">
                <button type="submit" class="btn btn-danger btn-sm">🗑 Eliminar</button>
              </form>
            <?php endif; ?>
          </div>
        </form>

      </div><!-- /comments-section -->
    </div>
  </div><!-- /book-detail -->

</main>

<footer>
  <p><?= SITE_NAME ?> &copy; <?= date('Y') ?> · <a href="home.php">← Volver a la Biblioteca</a></p>
</footer>

<script>
function setRating(v) {
  document.getElementById('rating-value').value = v;
  document.querySelectorAll('.rating-star').forEach(function(s){
    var active = parseInt(s.dataset.value) <= v;
    s.classList.toggle('on', active);
    s.style.color = '';
  });
}
var picker = document.getElementById('star-picker');
picker.querySelectorAll('.rating-star').forEach(function(s){
  s.addEventListener('mouseenter', function(){
    var v = parseInt(this.dataset.value);
    picker.querySelectorAll('.rating-star').forEach(function(x){
      x.style.color = parseInt(x.dataset.value) <= v ? 'var(--star)' : 'var(--border-2)';
    });
  });
});
picker.addEventListener('mouseleave', function(){
  picker.querySelectorAll('.rating-star').forEach(function(s){ s.style.color = ''; });
});
</script>
</body>
</html>
