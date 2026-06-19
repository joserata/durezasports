<?php
require 'conexion.php';

header('Content-Type: application/json');

$talla_id = isset($_GET['talla_id']) ? (int)$_GET['talla_id'] : 0;

$consumption_values = null;

if ($talla_id > 0) {
    $sql = "SELECT tela, hilo, botones FROM Tallas WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $talla_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        $consumption_values = [
            'tela' => (float)$row['tela'],
            'hilo' => (float)$row['hilo'],
            'botones' => (int)$row['botones']
        ];
    }
    mysqli_stmt_close($stmt);
}

echo json_encode($consumption_values);

mysqli_close($conn);
?>
