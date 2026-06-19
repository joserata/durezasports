<?php
require 'conexion.php';

header('Content-Type: application/json');

$prenda_id = isset($_GET['prenda_id']) ? (int)$_GET['prenda_id'] : 0;
$talla_name = isset($_GET['talla_name']) ? $_GET['talla_name'] : '';

$consumption_values = null;

if ($prenda_id > 0 && !empty($talla_name)) {
    $sql = "SELECT id, tela, hilo, botones FROM Tallas WHERE prenda_id = ? AND talla = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "is", $prenda_id, $talla_name);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        $consumption_values = [
            'id' => (int)$row['id'],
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
