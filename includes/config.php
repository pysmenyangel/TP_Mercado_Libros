<?php
// ============================================================
// ARCHIVO: config.php
// QUÉ HACE: Guarda los datos para conectarse a la base de datos.
// Es como la "llave" para abrir la puerta de la base de datos.
// ============================================================

// Nombre del servidor donde vive la base de datos
// En hostings compartidos el host siempre es localhost
define('DB_HOST', 'localhost');

// Nombre de la base de datos
define('DB_NAME', 'icei_41417021_Biblioteca');

// Usuario de la base de datos
define('DB_USER', 'icei_41417021');

// Contraseña de vPanel y base de datos
define('DB_PASS', 'Angel-4444');

// Nombre del sitio (aparece en el título de las páginas)
define('SITE_NAME', 'Mercado de Libros');

// URL base del sitio
define('BASE_URL', 'http://mercado-libros.iceiy.com');

// ============================================================
// Esta función crea la conexión a MySQL usando PDO.
// PDO es una forma segura y moderna de hablar con la base de datos.
// ============================================================
function getDB() {
    static $pdo = null; // "static" guarda la conexión para reutilizarla

    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            // Si hay error de conexión, muestra un mensaje amigable
            die('<div style="font-family:monospace;background:#1a0a0a;color:#ff6b6b;padding:2rem;text-align:center;">
                <h2>⚠ Error de conexión a la base de datos</h2>
                <p>Verificá que la contraseña en config.php sea correcta.</p>
                <small>' . htmlspecialchars($e->getMessage()) . '</small>
            </div>');
        }
    }
    return $pdo;
}

// ============================================================
// Iniciamos la sesión de PHP. Una "sesión" es como una memoria
// temporal que recuerda quién está logueado en el sitio.
// ============================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
