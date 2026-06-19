<?php
session_start();
include '..\conexion.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID de insumo no especificado.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $unidad_medida = $_POST['unidad_medida'];
    $cantidad_actual = $_POST['cantidad_actual'];
    $cantidad_minima = $_POST['cantidad_minima'];

    $sql = "UPDATE insumos SET nombre = ?, descripcion = ?, unidad_medida = ?, cantidad_actual = ?, cantidad_minima = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssddi", $nombre, $descripcion, $unidad_medida, $cantidad_actual, $cantidad_minima, $id);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['message'] = "Insumo actualizado exitosamente.";
        $_SESSION['message_type'] = "success";
        header("Location: read_insumos.php");
        exit();
    } else {
        $message = "Error al actualizar insumo: " . mysqli_error($conn);
        $message_type = "danger";
    }
    mysqli_stmt_close($stmt);
}

// Fetch the existing data for the form
$sql = "SELECT * FROM insumos WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$insumo = mysqli_fetch_assoc($result);

if (!$insumo) {
    die("Insumo no encontrado.");
}
mysqli_stmt_close($stmt);

?>

<?php include '..\header.php'; ?>

<div class="admin-wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="container mt-4">
            <h1>Editar Insumo</h1>
            <?php if (isset($message)): ?>
                <div class="alert alert-<?php echo $message_type; ?>" role="alert">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            <form action="update_insumos.php?id=<?php echo $id; ?>" method="post">
                <div class="form-group">
                    <label for="nombre">Nombre:</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo htmlspecialchars($insumo['nombre']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="descripcion">Descripción:</label>
                    <textarea class="form-control" id="descripcion" name="descripcion"><?php echo htmlspecialchars($insumo['descripcion']); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="unidad_medida">Unidad de Medida:</label>
                    <input type="text" class="form-control" id="unidad_medida" name="unidad_medida" value="<?php echo htmlspecialchars($insumo['unidad_medida']); ?>">
                </div>
                <div class="form-group">
                    <label for="cantidad_actual">Cantidad Actual:</label>
                    <input type="number" step="0.01" class="form-control" id="cantidad_actual" name="cantidad_actual" value="<?php echo htmlspecialchars($insumo['cantidad_actual']); ?>">
                </div>
                <div class="form-group">
                    <label for="cantidad_minima">Cantidad Mínima:</label>
                    <input type="number" step="0.01" class="form-control" id="cantidad_minima" name="cantidad_minima" value="<?php echo htmlspecialchars($insumo['cantidad_minima']); ?>">
                </div>
                <button type="submit" class="btn btn-primary">Actualizar Insumo</button>
            </form>
            <br>
            <a href="read_insumos.php" class="btn btn-secondary">Volver al Listado</a>
        </div>
    </div>
</div>

<?php 
if ($conn) {
    mysqli_close($conn);
}
include '..\footer.php'; 
?>
