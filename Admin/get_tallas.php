<?php
include '../conexion.php';

// Verificar conexión
if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}

header('Content-Type: application/json; charset=utf-8');

$sql = "SELECT id, talla, pecho, largo, manga, espalda FROM tallas ORDER BY talla ASC";
$result = mysqli_query($conn, $sql);

$tallas = array();

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $tallas[] = $row;
    }
}

echo json_encode($tallas, JSON_UNESCAPED_UNICODE);

mysqli_close($conn);
?>
