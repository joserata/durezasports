<?php
include '../conexion.php';

$error = '';
$id = $_GET['id'] ?? null;

if (!$id || !filter_var($id, FILTER_VALIDATE_INT)) {
    header("Location: read_servicios.php");
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];

    if (empty($titulo) || empty($descripcion)) {
        $error = "Todos los campos son obligatorios.";
    } else {
        $sql = "UPDATE servicios SET titulo = ?, descripcion = ? WHERE id = ?";
        if ($stmt = mysqli_prepare($conn, $sql)) {
            mysqli_stmt_bind_param($stmt, "ssi", $titulo, $descripcion, $id);
            if (mysqli_stmt_execute($stmt)) {
                header("Location: read_servicios.php?status=updated");
                exit();
            } else {
                $error = "Error al actualizar la base de datos.";
            }
            mysqli_stmt_close($stmt);
        }
    }
}

// Fetch current data for the form
if (!isset($titulo)) { // Only fetch if not a failed POST request
    $sql_select = "SELECT titulo, descripcion FROM servicios WHERE id = ?";
    if ($stmt_select = mysqli_prepare($conn, $sql_select)) {
        mysqli_stmt_bind_param($stmt_select, "i", $id);
        mysqli_stmt_execute($stmt_select);
        $result = mysqli_stmt_get_result($stmt_select);
        $servicio = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt_select);

        if (!$servicio) {
            header("Location: read_servicios.php");
            exit();
        }
        $titulo = $servicio['titulo'];
        $descripcion = $servicio['descripcion'];
    } else {
        die("Error al preparar la consulta de selecciÃ³n.");
    }
}

include '../header.php';
?>

<div class="admin-wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="container">
            <h1 class="mt-4">Editar Servicio #<?php echo htmlspecialchars($id); ?></h1>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="update_servicio.php?id=<?php echo htmlspecialchars($id); ?>" method="post">
                <div class="form-group">
                    <label for="titulo">TÃ­tulo</label>
                    <input type="text" class="form-control" id="titulo" name="titulo" value="<?php echo htmlspecialchars($titulo); ?>" required>
                </div>
                <div class="form-group">
                    <label for="descripcion">DescripciÃ³n</label>
                    <textarea class="form-control tinymce-editor" id="descripcion" name="descripcion" rows="10" required><?php echo htmlspecialchars($descripcion); ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Actualizar Servicio</button>
                <a href="read_servicios.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>

<?php
mysqli_close($conn);
include '../footer.php';
?>
