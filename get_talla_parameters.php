<?php
require 'conexion.php';

header('Content-Type: application/json');

$talla_id = isset($_GET['talla_id']) ? (int)$_GET['talla_id'] : 0;

$talla_parameters = null;

if ($talla_id > 0) {
    $sql = "SELECT pecho, largo, manga, espalda FROM Tallas WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $talla_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        $talla_parameters = [
            'pecho' => (float)$row['pecho'],
            'largo' => (float)$row['largo'],
            'manga' => (float)$row['manga'],
            'espalda' => (int)$row['espalda']
        ];
    }
    mysqli_stmt_close($stmt);
}

echo json_encode($talla_parameters);

mysqli_close($conn);
?>
