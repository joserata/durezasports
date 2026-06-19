<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
    header("Location: /");
    exit;
}
include '../conexion.php';

// Procesar eliminaciÃ³n si se solicita
if (isset($_GET['delete_id'])) {
    $id_a_eliminar = $_GET['delete_id'];
    // Opcional: eliminar el archivo de imagen del servidor
    $sql_select = "SELECT imagen FROM banners WHERE id = ?";
    if ($stmt_select = mysqli_prepare($conn, $sql_select)) {
        mysqli_stmt_bind_param($stmt_select, "i", $id_a_eliminar);
        mysqli_stmt_execute($stmt_select);
        mysqli_stmt_bind_result($stmt_select, $imagen_a_eliminar);
        if (mysqli_stmt_fetch($stmt_select)) {
            if ($imagen_a_eliminar && file_exists('../images/' . $imagen_a_eliminar)) {
                unlink('../images/' . $imagen_a_eliminar);
            }
        }
        mysqli_stmt_close($stmt_select);
    }

    // Eliminar el registro de la base de datos
    $sql_delete = "DELETE FROM banners WHERE id = ?";
    if ($stmt_delete = mysqli_prepare($conn, $sql_delete)) {
        mysqli_stmt_bind_param($stmt_delete, "i", $id_a_eliminar);
        if (mysqli_stmt_execute($stmt_delete)) {
            header("Location: read_banners.php?status=deleted");
            exit();
        } else {
            // Manejo de error
        }
        mysqli_stmt_close($stmt_delete);
    }
}

$sql = "SELECT id, imagen, titulo, descripcion FROM banners";
$result = mysqli_query($conn, $sql);

include '../header.php';
?>

<div class="admin-wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="container">
            <h1 class="mt-4">Gestionar Banners</h1>
            <a href="create_banner.php" class="btn btn-success mb-3">➕ Crear Nuevo Banner</a>

            <?php
            if (isset($_GET['status'])) {
                $status = $_GET['status'];
                if ($status == 'created') {
                    echo '<div class="alert alert-success">Banner creado exitosamente.</div>';
                }
                if ($status == 'updated') {
                    echo '<div class="alert alert-info">Banner actualizado exitosamente.</div>';
                }
                if ($status == 'deleted') {
                    echo '<div class="alert alert-danger">Banner eliminado exitosamente.</div>';
                }
            }
            ?>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>ID</th>
                            <th>Imagen</th>
                            <th>TÃ­tulo</th>
                            <th>DescripciÃ³n</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result && mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row["id"] . "</td>";
                                echo '<td><img src="../images/" . htmlspecialchars($row["imagen"]) . "" alt="" . htmlspecialchars($row["titulo"]) . "" style="max-width: 150px; max-height: 75px;"></td>';
                                echo "<td>" . htmlspecialchars($row["titulo"]) . "</td>";
                                echo "<td>" . htmlspecialchars($row["descripcion"]) . "</td>";
                                echo "<td>";
                                echo '<a href="update_banner.php?id=' . $row["id"] . '" class="btn btn-primary btn-sm">✏️ Editar</a> ';
                                echo '<a href="read_banners.php?delete_id=' . $row["id"] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'¿Estás seguro de que quieres eliminar este banner?\');">🗑️ Eliminar</a>';
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan=\"5\" class=\"text-center\">No hay banners registrados.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
mysqli_close($conn);
include '../footer.php';
?>