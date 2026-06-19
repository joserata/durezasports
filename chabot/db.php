<?php
$conexion = new mysqli("localhost", "root", "", "portal_web_tech");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>
