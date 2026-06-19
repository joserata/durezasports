<?php
$servername = "localhost";  // Cambia esto si tu servidor de base de datos no está en localhost
$username = "u139716009_Dureza";         // Tu nombre de usuario de MySQL
$password = "Duro2025*/";             // Tu contraseña de MySQL (deja vacío si no tienes una)
$dbname = "u139716009_durezasport";  // Cambia esto por el nombre de tu base de datos

// Crear conexión
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Verificar la conexión
if (!$conn) {
    die("Conexión fallida: " . mysqli_connect_error());
}
?>
