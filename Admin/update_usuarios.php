<?php
session_start();
include '..\conexion.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID de usuario no especificado.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $rol = $_POST['rol'];
    $contrasena = $_POST['contrasena'];

    if (!empty($contrasena)) {
        // Hash the new password
        $hashed_password = password_hash($contrasena, PASSWORD_DEFAULT);
        $sql = "UPDATE usuarios SET nombre = ?, correo = ?, rol = ?, contrasena = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssi", $nombre, $correo, $rol, $hashed_password, $id);
    } else {
        // Don't update the password
        $sql = "UPDATE usuarios SET nombre = ?, correo = ?, rol = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssi", $nombre, $correo, $rol, $id);
    }

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['message'] = "Usuario actualizado exitosamente.";
        $_SESSION['message_type'] = "success";
        header("Location: read_usuarios.php");
        exit();
    } else {
        $message = "Error al actualizar usuario: " . mysqli_error($conn);
        $message_type = "danger";
    }
    mysqli_stmt_close($stmt);
}

// Fetch the existing data for the form
$sql = "SELECT nombre, correo, rol FROM usuarios WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$usuario = mysqli_fetch_assoc($result);

if (!$usuario) {
    die("Usuario no encontrado.");
}
mysqli_stmt_close($stmt);

?>

<?php include '..\header.php'; ?>

<div class="admin-wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="container mt-4">
            <h1>Editar Usuario</h1>
            <?php if (isset($message)): ?>
                <div class="alert alert-<?php echo $message_type; ?>" role="alert">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            <form action="update_usuarios.php?id=<?php echo $id; ?>" method="post">
                <div class="form-group">
                    <label for="nombre">Nombre:</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="correo">Correo Electrónico:</label>
                    <input type="email" class="form-control" id="correo" name="correo" value="<?php echo htmlspecialchars($usuario['correo']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="contrasena">Nueva Contraseña (dejar en blanco para no cambiar):</label>
                    <input type="password" class="form-control" id="contrasena" name="contrasena">
                </div>
                <div class="form-group">
                    <label for="rol">Rol:</label>
                    <select class="form-control" id="rol" name="rol">
                        <option value="operador" <?php echo ($usuario['rol'] == 'operador') ? 'selected' : ''; ?>>Operador</option>
                        <option value="admin" <?php echo ($usuario['rol'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Actualizar Usuario</button>
            </form>
            <br>
            <a href="read_usuarios.php" class="btn btn-secondary">Volver al Listado</a>
        </div>
    </div>
</div>

<?php 
if ($conn) {
    mysqli_close($conn);
}
include '..\footer.php'; 
?>
