<?php
// Archivo: cargar_tallas.php

$host = 'localhost';
$user = 'root';
$password = '123';
$database = 'gestion_prendas';

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Obtener el ID de la prenda seleccionada
$prenda_id = isset($_GET['prenda']) ? intval($_GET['prenda']) : 0;

if ($prenda_id > 0) {
    $query = "SELECT id, talla FROM Tallas WHERE prenda_id = $prenda_id";
    $resultado = mysqli_query($conn, $query);

    $tallas = [];
    while ($fila = mysqli_fetch_assoc($resultado)) {
        $tallas[] = [
            'id' => $fila['id'],
            'talla' => $fila['talla']
        ];
    }

    echo json_encode($tallas);
} else {
    echo json_encode([]);
}

mysqli_close($conn);
?>

