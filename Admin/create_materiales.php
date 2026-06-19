<?php
include '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre            = $_POST['nombre'];
    $descripcion       = $_POST['descripcion'];
    $unidad_medida     = $_POST['unidad_medida'];
    $cantidad_actual   = $_POST['cantidad_actual'];
    $cantidad_minima   = $_POST['cantidad_minima'];

    $sql = "INSERT INTO materiasprimas (nombre, descripcion, unidad_medida, cantidad_actual, cantidad_minima) 
            VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssdd", $nombre, $descripcion, $unidad_medida, $cantidad_actual, $cantidad_minima);

    if (mysqli_stmt_execute($stmt)) {
        $message = "✅ Materia prima creada exitosamente.";
        $message_type = "success";
    } else {
        $message = "❌ Error al crear materia prima: " . mysqli_error($conn);
        $message_type = "danger";
    }
    mysqli_stmt_close($stmt);
}
?>

<?php include '../header.php'; ?>

<div class="admin-wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="container mt-4">
            <h1>Crear Nueva Materia Prima</h1>

            <?php if (isset($message)): ?>
                <div class="alert alert-<?php echo $message_type; ?>" role="alert">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form action="create_materiales.php" method="post">
                <!-- Nombre -->
                <div class="form-group">
                    <label for="nombre">Nombre:</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required>
                </div>

                <!-- Descripción -->
                <div class="form-group">
                    <label for="descripcion">Descripción:</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
                </div>

                <!-- Unidad de Medida -->
                <div class="form-group">
                    <label for="unidad_medida">Unidad de Medida:</label>
                    <input type="text" class="form-control" id="unidad_medida" name="unidad_medida" placeholder="Ej: metros, kg, litros" required>
                </div>

                <!-- Cantidad Actual -->
                <div class="form-group">
                    <label for="cantidad_actual">Cantidad Actual:</label>
                    <input type="number" step="0.01" class="form-control" id="cantidad_actual" name="cantidad_actual" value="0" required>
                </div>

                <!-- Cantidad Mínima -->
                <div class="form-group">
                    <label for="cantidad_minima">Cantidad Mínima:</label>
                    <input type="number" step="0.01" class="form-control" id="cantidad_minima" name="cantidad_minima" value="0" required>
                </div>

                <button type="submit" class="btn btn-primary">Crear Materia Prima</button>
            </form>

            <br>
            <a href="read_materiales.php" class="btn btn-secondary">Ver Materias Primas</a>
        </div>
    </div>
</div>

<?php mysqli_close($conn); ?>
<?php include '../footer.php'; ?>
