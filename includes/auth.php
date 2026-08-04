<?php
// ============================================================
// ARCHIVO: auth.php
// QUÉ HACE: Contiene funciones de seguridad: login, logout,
// registro, y verificación de si alguien está logueado.
// ============================================================

require_once __DIR__ . '/config.php';

// ============================================================
// isLoggedIn(): Verifica si el usuario está logueado.
// Mira si existe la variable $_SESSION['user_id'].
// ============================================================
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// ============================================================
// isAdmin(): Verifica si el usuario es administrador.
// ============================================================
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// ============================================================
// requireLogin(): Si el usuario NO está logueado, lo manda
// de regreso al login automáticamente.
// ============================================================
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . BASE_URL . '/index.php?msg=login_required');
        exit;
    }
}

// ============================================================
// requireAdmin(): Solo deja pasar a los administradores.
// ============================================================
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: ' . BASE_URL . '/home.php?msg=no_permission');
        exit;
    }
}

// ============================================================
// loginUser(): Verifica usuario y contraseña.
// Retorna true si todo está bien, false si algo falla.
// ============================================================
function loginUser($email, $password, $remember = false) {
    $db = getDB();

    // Busca al usuario por email (con consulta preparada — protege de SQL injection)
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        // Guardamos datos del usuario en la sesión
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email']    = $user['email'];
        $_SESSION['role']     = $user['role'];

        // ¿Quiere que lo recuerden? Guardamos una cookie por 30 días
        if ($remember) {
            $token = bin2hex(random_bytes(32)); // Token aleatorio seguro
            $expires = time() + (30 * 24 * 60 * 60); // 30 días en segundos

            // Guardamos el token en la base de datos
            $stmt2 = $db->prepare("UPDATE users SET remember_token = ? WHERE id = ?");
            $stmt2->execute([$token, $user['id']]);

            // Guardamos la cookie en el navegador del usuario
            setcookie('remember_token', $token, $expires, '/');
            setcookie('remember_id', $user['id'], $expires, '/');
        }

        // Actualizamos la fecha del último login
        $db->prepare("UPDATE users SET last_login = NOW() WHERE id = ?")->execute([$user['id']]);

        return true;
    }
    return false;
}

// ============================================================
// checkRememberCookie(): Al abrir el sitio, mira si hay una
// cookie guardada y loguea automáticamente al usuario.
// ============================================================
function checkRememberCookie() {
    if (!isLoggedIn() && isset($_COOKIE['remember_token'], $_COOKIE['remember_id'])) {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE id = ? AND remember_token = ? LIMIT 1");
        $stmt->execute([$_COOKIE['remember_id'], $_COOKIE['remember_token']]);
        $user = $stmt->fetch();

        if ($user) {
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email']    = $user['email'];
            $_SESSION['role']     = $user['role'];
        }
    }
}

// ============================================================
// registerUser(): Crea una nueva cuenta de usuario.
// ============================================================
function registerUser($username, $email, $password) {
    $db = getDB();

    // ¿Ya existe ese email?
    $stmt = $db->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        return ['success' => false, 'error' => 'Este email ya está registrado.'];
    }

    // ¿Ya existe ese username?
    $stmt2 = $db->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
    $stmt2->execute([$username]);
    if ($stmt2->fetch()) {
        return ['success' => false, 'error' => 'Ese nombre de usuario ya está en uso.'];
    }

    // password_hash() convierte la contraseña a un código irreconocible (hash)
    // NUNCA guardamos contraseñas en texto plano — esto es seguridad básica.
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    $stmt3 = $db->prepare("INSERT INTO users (username, email, password, role, created_at) VALUES (?, ?, ?, 'user', NOW())");
    $stmt3->execute([$username, $email, $hashedPassword]);

    return ['success' => true, 'id' => $db->lastInsertId()];
}

// ============================================================
// logoutUser(): Destruye la sesión y borra las cookies.
// ============================================================
function logoutUser() {
    if (isset($_SESSION['user_id'])) {
        $db = getDB();
        $db->prepare("UPDATE users SET remember_token = NULL WHERE id = ?")->execute([$_SESSION['user_id']]);
    }

    session_destroy();

    // Borramos las cookies poniendo fecha en el pasado
    setcookie('remember_token', '', time() - 3600, '/');
    setcookie('remember_id', '', time() - 3600, '/');
}

// Ejecutamos al cargar: verificamos si hay cookie de "recordarme"
checkRememberCookie();
?>
