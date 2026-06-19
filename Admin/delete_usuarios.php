<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
    header("Location: /");
    exit;
}
include '../conexion.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    $_SESSION['message'] = "ID de usuario no especificado.";
    $_SESSION['message_type'] = "danger";
    header("Location: read_usuarios.php");
    exit();
}

// Optional: Add a check to prevent users from deleting their own account, or the main admin account.
// For example, if the main admin has id = 1
/*
if ($id == 1) { // or if ($id == $_SESSION['user_id'])
    $_SESSION['message'] = "No puedes eliminar este usuario.";
    $_SESSION['message_type'] = "danger";
    header("Location: read_usuarios.php");
    exit();
}
*/

$sql = "DELETE FROM usuarios WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['message'] = "Usuario eliminado exitosamente.";
    $_SESSION['message_type'] = "success";
} else {
    $_SESSION['message'] = "Error al eliminar usuario: " . mysqli_error($conn);
    $_SESSION['message_type'] = "danger";
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

header("Location: read_usuarios.php");
exit();
?>
