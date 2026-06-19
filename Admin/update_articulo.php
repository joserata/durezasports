<?php
include '../conexion.php';

$error = '';
$id = $_GET['id'] ?? null;

if (!$id || !filter_var($id, FILTER_VALIDATE_INT)) {
    header("Location: read_articulos.php");
    exit();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $id_categoria = $_POST['id_categoria'];
    $current_imagen = $_POST['current_imagen'];

    if (empty($titulo) || empty($descripcion) || !isset($precio)) {
        $error = "Todos los campos son obligatorios.";
    } elseif (!is_numeric($precio)) {
        $error = "El precio debe ser un nÃºmero.";
    } else {
        $imagen_a_actualizar = $current_imagen;

        // Check for new image upload
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == UPLOAD_ERR_OK) {
            $target_dir = "../images/";
            $imageFileType = strtolower(pathinfo($_FILES["imagen"]["name"], PATHINFO_EXTENSION));
            $new_filename = uniqid('articulo_', true) . '.' . $imageFileType;
            $target_file = $target_dir . $new_filename;

            $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (!in_array($imageFileType, $allowed_types)) {
                $error = "Solo se permiten archivos JPG, JPEG, PNG, GIF y WEBP.";
            } elseif ($_FILES["imagen"]["size"] > 5000000) { // 5MB limit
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
            $sql = "UPDATE articulos 
        SET titulo = ?, descripcion = ?, precio = ?, imagen = ?, id_categoria = ?
        WHERE id = ?";
            if ($stmt = mysqli_prepare($conn, $sql)) {
                mysqli_stmt_bind_param(
    $stmt,
    "sssisi",
    $titulo,
    $descripcion,
    $precio,
    $imagen_a_actualizar,
    $id_categoria,
    $id
);
                if (mysqli_stmt_execute($stmt)) {
                    header("Location: read_articulos.php?status=updated");
                    exit();
                } else {
                    $error = "Error al actualizar la base de datos.";
                }
                mysqli_stmt_close($stmt);
            }
        }
    }
}

// Fetch current data for the form
if (!isset($titulo)) { // Only fetch if not a failed POST request
    $sql_select = "SELECT titulo, descripcion, precio, imagen FROM articulos WHERE id = ?";
    if ($stmt_select = mysqli_prepare($conn, $sql_select)) {
        mysqli_stmt_bind_param($stmt_select, "i", $id);
        mysqli_stmt_execute($stmt_select);
        $result = mysqli_stmt_get_result($stmt_select);
        $articulo = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt_select);

        if (!$articulo) {
            header("Location: read_articulos.php");
            exit();
        }
        $titulo = $articulo['titulo'];
        $descripcion = $articulo['descripcion'];
        $precio = $articulo['precio'];
        $imagen = $articulo['imagen'];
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
            <h1 class="mt-4">Editar Articulo #<?php echo htmlspecialchars($id); ?></h1>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="update_articulo.php?id=<?php echo htmlspecialchars($id); ?>" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="titulo">Titulo</label>
                    <input type="text" class="form-control" id="titulo" name="titulo" value="<?php echo htmlspecialchars($titulo); ?>" required>
                </div>
                <div class="form-group">
                    <label for="descripcion">DescripciÃ³n</label>
                    <textarea class="form-control tinymce-editor" id="descripcion" name="descripcion" rows="10" required><?php echo htmlspecialchars($descripcion); ?></textarea>
                </div>
                <div class="form-group">
    <label for="id_categoria">Categoría</label>

    <select class="form-control" name="id_categoria" required>
        <option value="">-- Selecciona categoría --</option>

        <?php
        $sql_cat = "SELECT id, nom_categoria FROM categorias ORDER BY nom_categoria";
        $result_cat = mysqli_query($conn, $sql_cat);

        while ($cat = mysqli_fetch_assoc($result_cat)) {
            $selected = ($cat['id'] == $id_categoria) ? 'selected' : '';

            echo '<option value="'.$cat['id'].'" '.$selected.'>'
                . htmlspecialchars($cat['nom_categoria']) .
            '</option>';
        }
        ?>
    </select>
</div>
                <div class="form-group">
                    <label for="precio">Precio</label>
                    <input type="number" class="form-control" id="precio" name="precio" value="<?php echo htmlspecialchars($precio); ?>" required>
                </div>
                <div class="form-group">

    <label><strong>Imagen Actual</strong></label>

    <div class="mb-3 text-center">

        <img
            id="previewActual"
            src="../<?php echo htmlspecialchars($imagen); ?>"
            alt="Imagen actual"
            style="
                max-width:300px;
                max-height:300px;
                border:1px solid #ddd;
                border-radius:10px;
                padding:5px;
                background:#fff;
                box-shadow:0 2px 10px rgba(0,0,0,.15);
            ">

    </div>

    <input
        type="hidden"
        name="current_imagen"
        value="<?php echo htmlspecialchars($imagen); ?>">

</div>

<div class="form-group">



    <input
        type="file"
        class="form-control-file"
        id="imagen"
        name="imagen"
        accept="image/*">

</div>
               
                <button type="submit" class="btn btn-primary">Actualizar Articulo</button>
                <a href="read_articulos.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
<script>

document.getElementById('imagen').addEventListener('change', function(e){

    const archivo = e.target.files[0];

    if(!archivo){
        return;
    }

    const lector = new FileReader();

    lector.onload = function(event){

        document.getElementById('previewActual').src =
            event.target.result;

    };

    lector.readAsDataURL(archivo);

});

</script>
<?php
mysqli_close($conn);
include '../footer.php';
?>
