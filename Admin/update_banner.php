<?php
include '../conexion.php';

$error = '';
$id = $_GET['id'] ?? null;

if (!$id || !filter_var($id, FILTER_VALIDATE_INT)) {
    header("Location: read_banners.php");
    exit();
}

// Manejo del POST para actualizar
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $current_imagen = $_POST['current_imagen'];

    if (empty($titulo) || empty($descripcion)) {
        $error = "El tÃ­tulo y la descripciÃ³n son obligatorios.";
    } else {
        $imagen_a_actualizar = $current_imagen;

        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == UPLOAD_ERR_OK) {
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
                    if ($current_imagen && file_exists($target_dir . $current_imagen)) {
                        unlink($target_dir . $current_imagen);
                    }
                    $imagen_a_actualizar = $new_filename;
                } else {
                    $error = "Hubo un error al subir la nueva imagen.";
                }
            }
        }

        if (empty($error)) {
            $sql = "UPDATE banners SET titulo = ?, descripcion = ?, imagen = ? WHERE id = ?";
            if ($stmt = mysqli_prepare($conn, $sql)) {
                mysqli_stmt_bind_param($stmt, "sssi", $titulo, $descripcion, $imagen_a_actualizar, $id);
                if (mysqli_stmt_execute($stmt)) {
                    header("Location: read_banners.php?status=updated");
                    exit();
                } else {
                    $error = "Error al actualizar la base de datos: " . mysqli_error($conn);
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}

// Obtener datos actuales para el formulario
if (!isset($titulo)) { // Solo si no viene de un POST fallido
    $sql_select = "SELECT titulo, descripcion, imagen FROM banners WHERE id = ?";
    if ($stmt_select = mysqli_prepare($conn, $sql_select)) {
        mysqli_stmt_bind_param($stmt_select, "i", $id);
        mysqli_stmt_execute($stmt_select);
        mysqli_stmt_bind_result($stmt_select, $titulo, $descripcion, $imagen);
        if (!mysqli_stmt_fetch($stmt_select)) {
            header("Location: read_banners.php");
            exit();
        }
        mysqli_stmt_close($stmt_select);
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
            <h1 class="mt-4">Editar Banner #<?php echo htmlspecialchars($id); ?></h1>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="update_banner.php?id=<?php echo htmlspecialchars($id); ?>" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="titulo">TÃ­tulo</label>
                    <input type="text" class="form-control" id="titulo" name="titulo" value="<?php echo htmlspecialchars($titulo); ?>" required>
                </div>
                <div class="form-group">
                    <label for="descripcion">DescripciÃ³n</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="4" required><?php echo htmlspecialchars($descripcion); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Imagen Actual</label>
                    <div>
                        <img src="../images/<?php echo htmlspecialchars($imagen); ?>" alt="Imagen actual" style="max-width: 250px; margin-bottom: 10px;">
                    </div>
                    <input type="hidden" name="current_imagen" value="<?php echo htmlspecialchars($imagen); ?>">
                </div>
                <div class="form-group">
                    <label for="imagen">Cambiar Imagen (Opcional)</label>
                    <input type="file" class="form-control-file" id="imagen" name="imagen">
                </div>
                <button type="submit" class="btn btn-primary">Actualizar Banner</button>
                <a href="read_banners.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>

<?php
mysqli_close($conn);
include '../footer.php';
?>