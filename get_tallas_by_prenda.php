<?php
require 'conexion.php';

header('Content-Type: application/json');

$prenda_ids = isset($_GET['prenda_ids']) ? $_GET['prenda_ids'] : [];

$tallas = [];

if (!empty($prenda_ids) && is_array($prenda_ids)) {
    // Sanitize each ID and create an IN clause
    $sanitized_ids = array_map('intval', $prenda_ids);
    $in_clause = implode(',', $sanitized_ids);

    // Select distinct tallas for any of the selected prenda_ids
    $sql = "SELECT DISTINCT id, talla FROM Tallas WHERE prenda_id IN ($in_clause) ORDER BY talla";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $tallas[] = [
                'id' => $row['id'],
                'talla' => $row['talla']
            ];
        }
    }
}

echo json_encode($tallas);

mysqli_close($conn);
?>