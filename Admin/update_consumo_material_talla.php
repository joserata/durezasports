<?php
include '../conexion.php';
include '../header.php';

$id_consumo = $_GET['id'] ?? null;

if (!$id_consumo || !filter_var($id_consumo, FILTER_VALIDATE_INT)) {
    // Redirect or die if ID is not valid
    echo "<div class='container mt-4'><div class='alert alert-danger'>ID de consumo no vÃ¡lido.</div></div>";
    include '../footer.php';
    exit();
}

// Fetch related data for dropdowns
$prendas_result = mysqli_query($conn, "SELECT id, nombre FROM prendas");
$materiales_result = mysqli_query($conn, "SELECT id, nombre FROM materiasprimas");
$tallas_result = mysqli_query($conn, "SELECT id, talla FROM tallas");

$consumo = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_prenda = $_POST['id_prenda'];
    $id_talla = $_POST['id_talla'];
    $id_materia_prima = $_POST['id_materia_prima'];
    $cantidad = $_POST['cantidad'];

    $sql = "UPDATE consumo_material_talla SET id_prenda = ?, id_talla = ?, id_materia_prima = ?, cantidad = ? WHERE id = ?";
    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "iiidi", $id_prenda, $id_talla, $id_materia_prima, $cantidad, $id_consumo);
        if (mysqli_stmt_execute($stmt)) {
            header("Location: read_consumo_material_talla.php?status=updated");
            exit();
        } else {
            $error = "Error al actualizar el consumo: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
} else {
    // Fetch current consumption data for the form
    $sql = "SELECT id_prenda, id_talla, id_materia_prima, cantidad FROM consumo_material_talla WHERE id = ?";
    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $id_consumo);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $consumo = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if (!$consumo) {
            echo "<div class='container mt-4'><div class='alert alert-danger'>Consumo no encontrado.</div></div>";
            include '../footer.php';
            exit();
        }
    } else {
        $error = "Error al preparar la consulta para obtener los datos.";
    }
}
?>

<div class="admin-wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="container">
            <h1 class="mt-4">Editar Consumo de Material por Talla</h1>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if ($consumo): ?>
            <form action="update_consumo_material_talla.php?id=<?php echo $id_consumo; ?>" method="post">
                <div class="form-group">
                    <label for="id_prenda">Prenda</label>
                    <select class="form-control" id="id_prenda" name="id_prenda" required>
                        <?php while($row = mysqli_fetch_assoc($prendas_result)): ?>
                            <option value="<?php echo $row['id']; ?>" <?php echo ($row['id'] == $consumo['id_prenda']) ? 'selected' : ''; ?> >
                                <?php echo htmlspecialchars($row['nombre']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="id_talla">Talla</label>
                    <select class="form-control" id="id_talla" name="id_talla" required>
                         <?php while($row = mysqli_fetch_assoc($tallas_result)): ?>
                            <option value="<?php echo $row['id']; ?>" <?php echo ($row['id'] == $consumo['id_talla']) ? 'selected' : ''; ?> >
                                <?php echo htmlspecialchars($row['talla']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="id_materia_prima">Materia Prima</label>
                    <select class="form-control" id="id_materia_prima" name="id_materia_prima" required>
                        <?php while($row = mysqli_fetch_assoc($materiales_result)): ?>
                            <option value="<?php echo $row['id']; ?>" <?php echo ($row['id'] == $consumo['id_materia_prima']) ? 'selected' : ''; ?> >
                                <?php echo htmlspecialchars($row['nombre']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="cantidad">Cantidad</label>
                    <input type="number" step="0.01" class="form-control" id="cantidad" name="cantidad" value="<?php echo htmlspecialchars($consumo['cantidad']); ?>" required>
                </div>

                <button type="submit" class="btn btn-primary">Actualizar Consumo</button>
                <a href="read_consumo_material_talla.php" class="btn btn-secondary">Cancelar</a>
            </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
mysqli_close($conn);
include '../footer.php';
?>