<?php
// Archivo: cargar_medidas.php

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'gestion_prendas';

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Obtener parámetros de la solicitud
$prenda_id = isset($_GET['prenda']) ? intval($_GET['prenda']) : 0;
$talla_id = isset($_GET['talla']) ? intval($_GET['talla']) : 0;

if ($prenda_id > 0 && $talla_id > 0) {
    $query = "SELECT pecho, largo, manga, espalda 
              FROM Tallas 
              WHERE prenda_id = $prenda_id AND id = $talla_id";

    $resultado = mysqli_query($conn, $query);

    if ($fila = mysqli_fetch_assoc($resultado)) {
        echo json_encode($fila);
    } else {
        echo json_encode(['pecho' => '', 'largo' => '', 'manga' => '', 'espalda' => '']);
    }
} else {
    echo json_encode(['pecho' => '', 'largo' => '', 'manga' => '', 'espalda' => '']);
}

mysqli_close($conn);
?>
