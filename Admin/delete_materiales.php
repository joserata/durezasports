<?php
include '..\conexion.php';

$id_material = $_GET['id'] ?? null;

if (!$id_material) {
    die("ID de material no especificado.");
}

$sql = "DELETE FROM materiales WHERE id_material = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_material);

if (mysqli_stmt_execute($stmt)) {
    echo "Material eliminado exitosamente.";
} else {
    echo "Error al eliminar material: " . mysqli_error($conn);
}
mysqli_stmt_close($stmt);
mysqli_close($conn);

echo "<br><a href=\"read_materiales.php\">Volver al Listado de Materiales</a>";
?>