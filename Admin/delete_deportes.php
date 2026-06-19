<?php
include '..\conexion.php';

$id_deporte = $_GET['id'] ?? null;

if (!$id_deporte) {
    die("ID de deporte no especificado.");
}

$sql = "DELETE FROM deportes WHERE id_deporte = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_deporte);

if (mysqli_stmt_execute($stmt)) {
    echo "Deporte eliminado exitosamente.";
} else {
    echo "Error al eliminar deporte: " . mysqli_error($conn);
}
mysqli_stmt_close($stmt);
mysqli_close($conn);

echo "<br><a href=\"read_deportes.php\">Volver al Listado de Deportes</a>";
?>