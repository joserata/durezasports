<?php
session_start();
include '..\conexion.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    $_SESSION['message'] = "ID de insumo no especificado.";
    $_SESSION['message_type'] = "danger";
    header("Location: read_insumos.php");
    exit();
}

$sql = "DELETE FROM insumos WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['message'] = "Insumo eliminado exitosamente.";
    $_SESSION['message_type'] = "success";
} else {
    $_SESSION['message'] = "Error al eliminar insumo: " . mysqli_error($conn);
    $_SESSION['message_type'] = "danger";
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

header("Location: read_insumos.php");
exit();
?>
