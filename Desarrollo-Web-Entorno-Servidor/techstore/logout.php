<?php
/**
 * logout.php — Cierre de sesión completo.
 * 1. Arranca la sesión para poder destruirla.
 * 2. Vacía el array de sesión.
 * 3. Destruye la sesión en el servidor.
 * 4. Caduca la cookie de sesión en el navegador.
 * 5. Vuelve al login.
 */
session_start();

$_SESSION = [];

session_destroy();

setcookie(session_name(), '', time() - 1000, '/');

header('Location: index.php');
exit;
