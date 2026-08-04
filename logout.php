<?php
// ============================================================
// ARCHIVO: logout.php
// QUÉ HACE: Cierra la sesión del usuario.
// Destruye todos los datos de sesión y borra las cookies de
// "Recordarme". Luego redirige al login.
// ============================================================

require_once 'includes/auth.php';

logoutUser(); // Esta función está definida en auth.php

// Redirigimos al login con un mensaje de confirmación
header('Location: index.php?msg=logged_out');
exit;
?>
