<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
    header("Location: /");
    exit;
}

include '../conexion.php';

// VALIDAR ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: read_categorias.php");
    exit;
}

$id = $_GET['id'];
$error = "";

// OBTENER DATOS ACTUALES
$sql = "SELECT * FROM categorias WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$categoria = mysqli_fetch_assoc($result);

if (!$categoria) {
    header("Location: read_categorias.php");
    exit;
}

// ACTUALIZAR
if (isset($_POST['update'])) {

    $nom_categoria = $_POST['nom_categoria'];
    $descripcion   = $_POST['descripcion'];

    $sql_update = "UPDATE categorias 
                   SET nom_categoria = ?, descripcion = ?
                   WHERE id = ?";

    if ($stmt2 = mysqli_prepare($conn, $sql_update)) {

        mysqli_stmt_bind_param($stmt2, "ssi", $nom_categoria, $descripcion, $id);

        if (mysqli_stmt_execute($stmt2)) {
            header("Location: read_categorias.php?status=updated");
            exit();
        } else {
            $error = "Error al actualizar la categoría.";
        }

        mysqli_stmt_close($stmt2);

    } else {
        $error = "Error en la consulta SQL.";
    }
}

include '../header.php';
?>

<div class="admin-wrapper">
    <?php include 'sidebar.php'; ?>

    <div class="admin-content">
        <div class="container">

            <h1 class="mt-4">✏️ Editar Categoría</h1>

            <?php if ($error != "") { ?>
                <div class="alert alert-danger">
                    <?= $error ?>
                </div>
            <?php } ?>

            <div class="card shadow p-4">

                <form method="POST">

                    <div class="form-group mb-3">
                        <label><strong>Nombre de la categoría</strong></label>
                        <input type="text"
                               name="nom_categoria"
                               class="form-control"
                               value="<?= htmlspecialchars($categoria['nom_categoria']) ?>"
                               required>
                    </div>

                    <div class="form-group mb-3">
                        <label><strong>Descripción</strong></label>
                        <textarea name="descripcion"
                                  class="form-control"
                                  rows="4"
                                  required><?= htmlspecialchars($categoria['descripcion']) ?></textarea>
                    </div>

                    <button type="submit"
                            name="update"
                            class="btn btn-primary">
                        💾 Actualizar categoría
                    </button>

                    <a href="read_categorias.php" class="btn btn-secondary">
                        ↩ Volver
                    </a>

                </form>

            </div>

        </div>
    </div>
</div>

<?php include '../footer.php'; ?>