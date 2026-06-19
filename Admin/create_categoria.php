<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
    header("Location: /");
    exit;
}

include '../conexion.php';

// CREAR CATEGORÍA
if (isset($_POST['guardar'])) {

    $nom_categoria = $_POST['nom_categoria'];
    $descripcion   = $_POST['descripcion'];

    $sql = "INSERT INTO categorias (nom_categoria, descripcion) VALUES (?, ?)";

    if ($stmt = mysqli_prepare($conn, $sql)) {

        mysqli_stmt_bind_param($stmt, "ss", $nom_categoria, $descripcion);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: read_categorias.php?status=created");
            exit();
        } else {
            $error = "Error al guardar la categoría.";
        }

        mysqli_stmt_close($stmt);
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

            <h1 class="mt-4">➕ Crear Categoría</h1>

            <?php if (isset($error)) { ?>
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
                               placeholder="Ej: Medicamentos, Belleza, etc."
                               required>
                    </div>

                    <div class="form-group mb-3">
                        <label><strong>Descripción</strong></label>
                        <textarea name="descripcion"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Describe la categoría..."
                                  required></textarea>
                    </div>

                    <button type="submit"
                            name="guardar"
                            class="btn btn-success">
                        💾 Guardar categoría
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