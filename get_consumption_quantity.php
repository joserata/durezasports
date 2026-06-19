<?php
require 'conexion.php';

header('Content-Type: application/json');

$prenda_id = isset($_GET['prenda_id']) ? (int)$_GET['prenda_id'] : 0;
$talla_name = isset($_GET['talla_name']) ? $_GET['talla_name'] : '';
$tipo_material = isset($_GET['tipo_material']) ? $_GET['tipo_material'] : '';
$material_id = isset($_GET['material_id']) ? (int)$_GET['material_id'] : 0;

$cantidad = null;

if ($prenda_id > 0 && !empty($talla_name) && !empty($tipo_material) && $material_id > 0) {
    // First, find the actual talla_id from the Tallas table based on prenda_id and talla_name
    $sql_find_talla_id = "SELECT id FROM Tallas WHERE prenda_id = ? AND talla = ?";
    $stmt_find_talla_id = mysqli_prepare($conn, $sql_find_talla_id);
    mysqli_stmt_bind_param($stmt_find_talla_id, "is", $prenda_id, $talla_name);
    mysqli_stmt_execute($stmt_find_talla_id);
    $result_find_talla_id = mysqli_stmt_get_result($stmt_find_talla_id);

    if ($row_talla_id = mysqli_fetch_assoc($result_find_talla_id)) {
        $actual_talla_id = $row_talla_id['id'];

        // Now, query consumo_detallado
        $sql_get_cantidad = "SELECT cantidad FROM consumo_detallado WHERE prenda_id = ? AND talla_id = ? AND tipo_material = ? AND material_id = ?";
        $stmt_get_cantidad = mysqli_prepare($conn, $sql_get_cantidad);
        mysqli_stmt_bind_param($stmt_get_cantidad, "iisi", $prenda_id, $actual_talla_id, $tipo_material, $material_id);
        mysqli_stmt_execute($stmt_get_cantidad);
        $result_get_cantidad = mysqli_stmt_get_result($stmt_get_cantidad);

        if ($row_cantidad = mysqli_fetch_assoc($result_get_cantidad)) {
            $cantidad = (float)$row_cantidad['cantidad'];
        }
        mysqli_stmt_close($stmt_get_cantidad);
    }
    mysqli_stmt_close($stmt_find_talla_id);
}

echo json_encode(['cantidad' => $cantidad]);

mysqli_close($conn);
?>
