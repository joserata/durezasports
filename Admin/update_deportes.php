<?php
include '..\conexion.php';

$id_deporte = $_GET['id'] ?? null;

if (!$id_deporte) {
    die("ID de deporte no especificado.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre_deporte = $_POST['nombre_deporte'];
    $descripcion_deporte = $_POST['descripcion_deporte'];

    $sql = "UPDATE deportes SET nombre_deporte = ?, descripcion_deporte = ? WHERE id_deporte = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssi", $nombre_deporte, $descripcion_deporte, $id_deporte);

    if (mysqli_stmt_execute($stmt)) {
        echo "Deporte actualizado exitosamente.";
    } else {
        echo "Error al actualizar deporte: " . mysqli_error($conn);
    }
    mysqli_stmt_close($stmt);
} else {
    $sql = "SELECT nombre_deporte, descripcion_deporte FROM deportes WHERE id_deporte = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_deporte);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $deporte = mysqli_fetch_assoc($result);

    if (!$deporte) {
        die("Deporte no encontrado.");
    }
    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Deporte</title>
</head>
<body>
    <h1>Editar Deporte</h1>
    <form action="update_deportes.php?id=<?php echo $id_deporte; ?>" method="post">
        <label for="nombre_deporte">Nombre del Deporte:</label><br>
        <input type="text" id="nombre_deporte" name="nombre_deporte" value="<?php echo htmlspecialchars($deporte['nombre_deporte']); ?>" required><br><br>
        <label for="descripcion_deporte">Descripción:</label><br>
        <textarea id="descripcion_deporte" name="descripcion_deporte"><?php echo htmlspecialchars($deporte['descripcion_deporte']); ?></textarea><br><br>
        <input type="submit" value="Actualizar Deporte">
    </form>
    <br>
    <a href="read_deportes.php">Volver al Listado de Deportes</a>
</body>
</html>
