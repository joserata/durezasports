<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
    header("Location: /");
    exit;
}
include '../conexion.php';
// Handle delete request
if (isset($_GET['delete_id'])) {
    $id_a_eliminar = $_GET['delete_id'];
    
    // First, get the image filename to delete the file
    $sql_select = "SELECT imagen FROM articulos WHERE id = ?";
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

    // Delete the record from the database
    $sql_delete = "DELETE FROM articulos WHERE id = ?";
    if ($stmt_delete = mysqli_prepare($conn, $sql_delete)) {
        mysqli_stmt_bind_param($stmt_delete, "i", $id_a_eliminar);
        if (mysqli_stmt_execute($stmt_delete)) {
            header("Location: read_articulos.php?status=deleted");
            exit();
        }
        mysqli_stmt_close($stmt_delete);
    }
}

$sql = "SELECT id, imagen, titulo, precio FROM articulos ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

include '../header.php';
?>

<div class="admin-wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="container">
            <h1 class="mt-4">Gestionar Articulos</h1>
            <a href="create_articulo.php" class="btn btn-success mb-3">⊕ Crear Nuevo Articulo</a>

            <?php
            if (isset($_GET['status'])) {
                $status = $_GET['status'];
                if ($status == 'created') {
                    echo '<div class="alert alert-success">Articulo creado exitosamente.</div>';
                }
                if ($status == 'updated') {
                    echo '<div class="alert alert-info">Articulo actualizado exitosamente.</div>';
                }
                if ($status == 'deleted') {
                    echo '<div class="alert alert-danger">Articulo eliminado exitosamente.</div>';
                }
            }
            ?>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>ID</th>
                            <th>Imagen</th>
                            <th>Titulo</th>
                            <th>Precio</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result && mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row["id"] . "</td>";
                                echo '<td><img src="../' . htmlspecialchars($row["imagen"]) . '" alt="' . htmlspecialchars($row["titulo"]) . '" style="max-width:100px;"></td>';
                                echo "<td>" . htmlspecialchars($row["titulo"]) . "</td>";
                                echo "<td>$" . htmlspecialchars($row["precio"]) . "</td>";
                                echo "<td>";
                                echo '<a href="update_articulo.php?id=' . $row["id"] . '" class="btn btn-primary btn-sm">✎ Editar</a> ';
                                echo '<a href="read_articulos.php?delete_id=' . $row["id"] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'¿Estás seguro de que quieres eliminar este articulo?\');">🗑️ Eliminar</a>';
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan=\"5\" class=\"text-center\">No hay articulos registrados.</td></tr>";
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
