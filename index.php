<?php
require_once 'includes/auth.php';
if (isLoggedIn()) { header('Location: home.php'); exit; }

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'login') {
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');
        if (empty($email) || empty($password)) {
            $error = 'Por favor, completá todos los campos.';
        } elseif (loginUser($email, $password, isset($_POST['remember']))) {
            header('Location: home.php?welcome=1'); exit;
        } else {
            $error = 'Email o contraseña incorrectos.';
        }
    } elseif ($action === 'register') {
        $username  = trim($_POST['username']  ?? '');
        $email     = trim($_POST['email']     ?? '');
        $password  = trim($_POST['password']  ?? '');
        $password2 = trim($_POST['password2'] ?? '');
        if (empty($username) || empty($email) || empty($password)) {
            $error = 'Todos los campos son obligatorios.';
        } elseif (strlen($username) < 3 || strlen($username) > 50) {
            $error = 'El usuario debe tener entre 3 y 50 caracteres.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'El email no es válido.';
        } elseif (strlen($password) < 6) {
            $error = 'La contraseña debe tener al menos 6 caracteres.';
        } elseif ($password !== $password2) {
            $error = 'Las contraseñas no coinciden.';
        } else {
            $result = registerUser($username, $email, $password);
            if ($result['success']) {
                loginUser($email, $password);
                header('Location: home.php?welcome=1&new=1'); exit;
            } else {
                $error = $result['error'];
            }
        }
    }
}
if (isset($_GET['msg']) && $_GET['msg'] === 'login_required')
    $error = 'Necesitás iniciar sesión para acceder.';
?>
<!DOCTYPE html>

<html lang="es" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ingresar — <?= SITE_NAME ?></title>
  <link rel="stylesheet" href="assets/style.css">
  <style>
    .cursor::after { content:'|'; animation:blink 1s step-end infinite; color:var(--accent); }
  </style>
</head>
<body>

<script>
(function(){
  var t = localStorage.getItem('ml-theme') || 'dark';
  document.documentElement.setAttribute('data-theme', t);
})();
</script>

<main class="auth-page">
  <div class="auth-card">

    <div class="auth-logo">
      <span class="logo-icon">📚</span>
      <h1 class="cursor"><?= SITE_NAME ?></h1>
      <p>Biblioteca Virtual · Aeofree</p>
    </div>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="auth-tabs">
      <div class="auth-tab active" id="tab-login" onclick="showTab('login',this)">↩ Ingresar</div>
      <div class="auth-tab" id="tab-register" onclick="showTab('register',this)">✦ Registrarse</div>
    </div>

    <!-- FORM LOGIN -->
    <form id="form-login" method="POST">
      <input type="hidden" name="action" value="login">
      <div class="form-group">
        <label class="form-label">Correo electrónico</label>
        <input class="form-input" type="email" name="email" placeholder="tu@email.com"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required autocomplete="email">
      </div>
      <div class="form-group">
        <label class="form-label">Contraseña</label>
        <input class="form-input" type="password" name="password" placeholder="••••••••" required autocomplete="current-password">
      </div>
      <div class="form-check mb-2">
        <input type="checkbox" id="remember" name="remember" value="1">
        <label for="remember">Recordar sesión por 30 días</label>
      </div>
      <button type="submit" class="btn btn-primary btn-full">
        Entrar a la Biblioteca →
      </button>
    </form>

    <!-- FORM REGISTER -->
    <form id="form-register" method="POST" style="display:none">
      <input type="hidden" name="action" value="register">
      <div class="form-group">
        <label class="form-label">Nombre de usuario</label>
        <input class="form-input" type="text" name="username" placeholder="TuNombre123"
               required minlength="3" maxlength="50" autocomplete="username">
      </div>
      <div class="form-group">
        <label class="form-label">Correo electrónico</label>
        <input class="form-input" type="email" name="email" placeholder="tu@email.com" required autocomplete="email">
      </div>
      <div class="form-grid-2">
        <div class="form-group">
          <label class="form-label">Contraseña</label>
          <input class="form-input" type="password" name="password" placeholder="Mínimo 6 caracteres" required minlength="6" autocomplete="new-password">
        </div>
        <div class="form-group">
          <label class="form-label">Repetir</label>
          <input class="form-input" type="password" name="password2" placeholder="Repetí tu contraseña" required minlength="6" autocomplete="new-password">
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-full">
        Crear mi cuenta →
      </button>
    </form>

    <p class="text-sm text-muted mt-2" style="text-align:center">
      Al registrarte leés completamente las condiciones de uso, entendiendolas y aceptándolas.
    </p>
  </div>
</main>

<script>
function showTab(tab, el) {
  document.getElementById('form-login').style.display    = 'none';
  document.getElementById('form-register').style.display = 'none';
  document.querySelectorAll('.auth-tab').forEach(t => t.classList.remove('active'));
  var f = document.getElementById('form-' + tab);
  f.style.display = 'block';
  f.style.animation = 'fadeUp 0.3s ease both';
  el.classList.add('active');
}
// Theme init
(function(){
  var t = localStorage.getItem('ml-theme') || 'dark';
  document.documentElement.setAttribute('data-theme', t);
})();
<?php if (isset($_POST['action']) && $_POST['action'] === 'register' && $error): ?>
showTab('register', document.getElementById('tab-register'));
<?php endif; ?>
</script>
</body>
</html>
