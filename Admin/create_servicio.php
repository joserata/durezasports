<?php
include '../conexion.php';

$titulo = '';
$descripcion = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];

    if (empty($titulo) || empty($descripcion)) {
        $error = "Todos los campos son obligatorios.";
    } else {
        $sql = "INSERT INTO servicios (titulo, descripcion) VALUES (?, ?)";
        if ($stmt = mysqli_prepare($conn, $sql)) {
            mysqli_stmt_bind_param($stmt, "ss", $titulo, $descripcion);
            if (mysqli_stmt_execute($stmt)) {
                header("Location: read_servicios.php?status=created");
                exit();
            } else {
                $error = "Error al guardar en la base de datos.";
            }
            mysqli_stmt_close($stmt);
        }
    }
}

include '../header.php';
?>

<div class="admin-wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="container">
            <h1 class="mt-4">Crear Nuevo Servicio</h1>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="create_servicio.php" method="post">
                <div class="form-group">
                    <label for="titulo">TÃ­tulo</label>
                    <input type="text" class="form-control" id="titulo" name="titulo" value="<?php echo htmlspecialchars($titulo); ?>" required>
                </div>
                <div class="form-group">
                    <label for="descripcion">DescripciÃ³n</label>
                    <textarea class="form-control tinymce-editor" id="descripcion" name="descripcion" rows="10" required><?php echo htmlspecialchars($descripcion); ?></textarea>
                </div>
                <button type="submit" class="btn btn-success">Crear Servicio</button>
                <a href="read_servicios.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>

<?php
if(isset($conn)) { mysqli_close($conn); }
include '../footer.php';
?>
