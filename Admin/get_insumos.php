<?php
include '../conexion.php';

if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}

header('Content-Type: application/json; charset=utf-8');

$sql = "SELECT id, nombre FROM insumos ORDER BY nombre ASC";
$result = mysqli_query($conn, $sql);

$insumos = array();

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $insumos[] = $row;
    }
}

echo json_encode($insumos, JSON_UNESCAPED_UNICODE);

mysqli_close($conn);
?>
