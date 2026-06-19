<?php
include '..\conexion.php';

$id_material = $_GET['id'] ?? null;

if (!$id_material) {
    die("ID de material no especificado.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre_material = $_POST['nombre_material'];
    $unidad_medida = $_POST['unidad_medida'];
    $costo_por_unidad = $_POST['costo_por_unidad'];

    $sql = "UPDATE materiales SET nombre_material = ?, unidad_medida = ?, costo_por_unidad = ? WHERE id_material = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssdi", $nombre_material, $unidad_medida, $costo_por_unidad, $id_material);

    if (mysqli_stmt_execute($stmt)) {
        $message = "Material actualizado exitosamente.";
        $message_type = "success";
    } else {
        $message = "Error al actualizar material: " . mysqli_error($conn);
        $message_type = "danger";
    }
    mysqli_stmt_close($stmt);
} else {
    $sql = "SELECT nombre_material, unidad_medida, costo_por_unidad FROM materiales WHERE id_material = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_material);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $material = mysqli_fetch_assoc($result);

    if (!$material) {
        die("Material no encontrado.");
    }
    mysqli_stmt_close($stmt);
}
?>

<?php include '..\header.php'; ?>

<div class="admin-wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="container mt-4">
            <h1>Editar Material</h1>
            <?php if (isset($message)): ?>
                <div class="alert alert-<?php echo $message_type; ?>" role="alert">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            <form action="update_materiales.php?id=<?php echo $id_material; ?>" method="post">
                <div class="form-group">
                    <label for="nombre_material">Nombre del Material:</label>
                    <input type="text" class="form-control" id="nombre_material" name="nombre_material" value="<?php echo htmlspecialchars($material['nombre_material']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="unidad_medida">Unidad de Medida:</label>
                    <input type="text" class="form-control" id="unidad_medida" name="unidad_medida" value="<?php echo htmlspecialchars($material['unidad_medida']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="costo_por_unidad">Costo por Unidad:</label>
                    <input type="number" step="0.01" class="form-control" id="costo_por_unidad" name="costo_por_unidad" value="<?php echo htmlspecialchars($material['costo_por_unidad']); ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Actualizar Material</button>
            </form>
            <br>
            <a href="read_materiales.php" class="btn btn-secondary">Volver al Listado de Materiales</a>
        </div>
    </div>
</div>

<?php mysqli_close($conn); ?>
<?php include '..\footer.php'; ?>