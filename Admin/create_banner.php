<?php
include '../conexion.php';

$titulo = '';
$descripcion = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $imagen = '';

    if (empty($titulo) || empty($descripcion)) {
        $error = "El tÃ­tulo y la descripciÃ³n son obligatorios.";
    } elseif (!isset($_FILES['imagen']) || $_FILES['imagen']['error'] != UPLOAD_ERR_OK) {
        $error = "Debes seleccionar un archivo de imagen vÃ¡lido.";
    } else {
        $target_dir = "../images/";
        $imageFileType = strtolower(pathinfo($_FILES["imagen"]["name"], PATHINFO_EXTENSION));
        $new_filename = uniqid('banner_', true) . '.' . $imageFileType;
        $target_file = $target_dir . $new_filename;

        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array($imageFileType, $allowed_types)) {
            $error = "Solo se permiten archivos JPG, JPEG, PNG y GIF.";
        } elseif ($_FILES["imagen"]["size"] > 5000000) { // 5MB lÃ­mite
            $error = "El archivo es demasiado grande. MÃ¡ximo 5MB.";
        } else {
            if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $target_file)) {
                $imagen = $new_filename;

                $sql = "INSERT INTO banners (titulo, descripcion, imagen) VALUES (?, ?, ?)";
                if ($stmt = mysqli_prepare($conn, $sql)) {
                    mysqli_stmt_bind_param($stmt, "sss", $titulo, $descripcion, $imagen);
                    if (mysqli_stmt_execute($stmt)) {
                        header("Location: read_banners.php?status=created");
                        exit();
                    } else {
                        $error = "Error al guardar en la base de datos: " . mysqli_error($conn);
                        unlink($target_file);
                    }
                    mysqli_stmt_close($stmt);
                } else {
                    $error = "Error al preparar la consulta: " . mysqli_error($conn);
                    unlink($target_file);
                }
            } else {
                $error = "Hubo un error al subir tu archivo.";
            }
        }
    }
}

include '../header.php';
?>

<div class="admin-wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="container">
            <h1 class="mt-4">Crear Nuevo Banner</h1>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="create_banner.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="titulo">TÃ­tulo</label>
                    <input type="text" class="form-control" id="titulo" name="titulo" value="<?php echo htmlspecialchars($titulo); ?>" required>
                </div>
                <div class="form-group">
                    <label for="descripcion">DescripciÃ³n</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="4" required><?php echo htmlspecialchars($descripcion); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="imagen">Imagen</label>
                    <input type="file" class="form-control-file" id="imagen" name="imagen" required>
                </div>
                <button type="submit" class="btn btn-success">Crear Banner</button>
                <a href="read_banners.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>

<?php
if(isset($conn)) { mysqli_close($conn); }
include '../footer.php';
?>