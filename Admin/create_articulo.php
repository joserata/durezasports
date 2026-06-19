<?php
include '../conexion.php';

$titulo = '';
$descripcion = '';
$precio = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $precio = $_POST['precio'];
    $imagen = '';

    if (empty($titulo) || empty($descripcion) || empty($precio)) {
        $error = "Todos los campos son obligatorios.";
    } elseif (!is_numeric($precio)) {
        $error = "El precio debe ser un nÃºmero vÃ¡lido.";
    } elseif (!isset($_FILES['imagen']) || $_FILES['imagen']['error'] != UPLOAD_ERR_OK) {
        $error = "Debes seleccionar un archivo de imagen vÃ¡lido.";
    } else {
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
                $imagen = 'images/' . $new_filename;

                $sql = "INSERT INTO articulos (titulo, descripcion, precio, imagen) VALUES (?, ?, ?, ?)";
                if ($stmt = mysqli_prepare($conn, $sql)) {
                    mysqli_stmt_bind_param($stmt, "ssis", $titulo, $descripcion, $precio, $imagen);
                    if (mysqli_stmt_execute($stmt)) {

    $id_articulo = mysqli_insert_id($conn);

    $codigo_unico = 'ART' . str_pad($id_articulo, 6, '0', STR_PAD_LEFT);

    if (!file_exists('../qr_articulos')) {
        mkdir('../qr_articulos', 0755, true);
    }

    $urlDetalle = "https://durezasports.com/articulo_detalle.php?id=" . $id_articulo;

    $archivo_qr = "../qr_articulos/articulo_" . $id_articulo . ".png";

    $apiQr = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=" .
             urlencode($urlDetalle);

    file_put_contents(
        $archivo_qr,
        file_get_contents($apiQr)
    );

    $ruta_db_qr = "qr_articulos/articulo_" . $id_articulo . ".png";

    $stmtQR = mysqli_prepare(
        $conn,
        "UPDATE articulos
         SET codigo_qr=?,
             codigo_unico=?
         WHERE id=?"
    );

    mysqli_stmt_bind_param(
        $stmtQR,
        "ssi",
        $ruta_db_qr,
        $codigo_unico,
        $id_articulo
    );

    mysqli_stmt_execute($stmtQR);
    mysqli_stmt_close($stmtQR);

    header("Location: read_articulos.php?status=created");
    exit();
} else {
                        $error = "Error al guardar en la base de datos.";
                        unlink($target_file);
                    }
                    mysqli_stmt_close($stmt);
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
            <h1 class="mt-4">Crear Nuevo Articulo</h1>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="create_articulo.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="titulo">Titulo</label>
                    <input type="text" class="form-control" id="titulo" name="titulo" value="<?php echo htmlspecialchars($titulo); ?>" required>
                </div>
                <div class="form-group">
                    <label for="descripcion">Descripción</label>
                    <textarea class="form-control tinymce-editor" id="descripcion" name="descripcion" rows="10" required><?php echo htmlspecialchars($descripcion); ?></textarea>
                </div>
                <div class="form-group">
    <label for="id_categoria">Categoría</label>

    <select class="form-control" id="id_categoria" name="id_categoria" required>
        <option value="">-- Selecciona una categoría --</option>

        <?php
        $sql_cat = "SELECT id, nom_categoria FROM categorias ORDER BY nom_categoria";
        $result_cat = mysqli_query($conn, $sql_cat);

        while ($cat = mysqli_fetch_assoc($result_cat)) {
            echo '<option value="' . $cat['id'] . '">'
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
    <label for="imagen">Imagen</label>

    <input
        type="file"
        class="form-control-file"
        id="imagen"
        name="imagen"
        accept="image/*"
        required>

    <div class="mt-3 text-center">

        <img
            id="previewImagen"
            src=""
            alt="Vista previa"
            style="
                display:none;
                max-width:350px;
                max-height:350px;
                border:1px solid #ddd;
                border-radius:10px;
                padding:5px;
                background:#fff;
                box-shadow:0 2px 10px rgba(0,0,0,.15);
            ">

    </div>
</div>
                <button type="submit" class="btn btn-success">Crear Articulo</button>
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

    lector.onload = function(evento){

        const preview =
            document.getElementById('previewImagen');

        preview.src = evento.target.result;
        preview.style.display = 'block';
    };

    lector.readAsDataURL(archivo);

});

</script>
<?php
if(isset($conn)) { mysqli_close($conn); }
include '../footer.php';
?>
