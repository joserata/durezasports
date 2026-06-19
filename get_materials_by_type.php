<?php
require 'conexion.php';

header('Content-Type: application/json');

$type = isset($_GET['type']) ? $_GET['type'] : '';

$materials = [];

if ($type === 'insumo') {
    $sql = "SELECT id, nombre, unidad_medida FROM insumos ORDER BY nombre";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $materials[] = $row;
        }
    }
} elseif ($type === 'materia_prima') {
    $sql = "SELECT id, nombre, unidad_medida FROM materiasprimas ORDER BY nombre";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $materials[] = $row;
        }
    }
}

echo json_encode($materials);

mysqli_close($conn);
?>
