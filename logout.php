<?php
session_start();

// 🔥 borrar todas las variables de sesión
$_SESSION = [];

// 🔥 destruir la sesión
session_destroy();

// 🔥 evitar cache del navegador
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// 🔥 redirigir
header("Location: login.php");
exit;