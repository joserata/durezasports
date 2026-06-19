<?php
// Archivo: cargar_materias_insumos.php

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'gestion_prendas';

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Obtener el tipo de datos (materias_primas o insumos)
$tipo = isset($_GET['tipo']) ? $_GET['tipo'] : '';

$datos = [];

if ($tipo === 'materias_primas') {
    $query = "SELECT id, nombre FROM insumos WHERE tipo = 'materia_prima'";
} elseif ($tipo === 'insumos') {
    $query = "SELECT id, nombre FROM insumos WHERE tipo IN ('hilo', 'botones', 'parches', 'otros')";
}

if (isset($query)) {
    $resultado = mysqli_query($conn, $query);

    while ($fila = mysqli_fetch_assoc($resultado)) {
        $datos[] = [
            'id' => $fila['id'],
            'nombre' => $fila['nombre']
        ];
    }
}

echo json_encode($datos);
mysqli_close($conn);
?>
