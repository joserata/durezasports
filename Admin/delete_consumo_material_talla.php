<?php
include '..\conexion.php';

$id_consumo = $_GET['id'] ?? null;

if (!$id_consumo) {
    die("ID de consumo no especificado.");
}

$sql = "DELETE FROM consumo_material_talla WHERE id_consumo = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_consumo);

if (mysqli_stmt_execute($stmt)) {
    echo "Consumo de material por talla eliminado exitosamente.";
} else {
    echo "Error al eliminar consumo de material por talla: " . mysqli_error($conn);
}
mysqli_stmt_close($stmt);
mysqli_close($conn);

echo "<br><a href=\"read_consumo_material_talla.php\">Volver al Listado de Consumos</a>";
?>