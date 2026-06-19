<?php
include '../conexion.php';

// Handle delete request
if (isset($_GET['delete_id'])) {
    $id_a_eliminar = $_GET['delete_id'];
    
    // Delete the record from the database
    $sql_delete = "DELETE FROM servicios WHERE id = ?";
    if ($stmt_delete = mysqli_prepare($conn, $sql_delete)) {
        mysqli_stmt_bind_param($stmt_delete, "i", $id_a_eliminar);
        if (mysqli_stmt_execute($stmt_delete)) {
            header("Location: read_servicios.php?status=deleted");
            exit();
        }
        mysqli_stmt_close($stmt_delete);
    }
}

$sql = "SELECT id, titulo, descripcion FROM servicios ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

include '../header.php';
?>

<div class="admin-wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="container">
            <h1 class="mt-4">Gestionar Servicios</h1>
            <a href="create_servicio.php" class="btn btn-success mb-3">⊕ Crear Nuevo Servicio</a>

            <?php
            if (isset($_GET['status'])) {
                $status = $_GET['status'];
                if ($status == 'created') {
                    echo '<div class="alert alert-success">Servicio creado exitosamente.</div>';
                }
                if ($status == 'updated') {
                    echo '<div class="alert alert-info">Servicio actualizado exitosamente.</div>';
                }
                if ($status == 'deleted') {
                    echo '<div class="alert alert-danger">Servicio eliminado exitosamente.</div>';
                }
            }
            ?>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>Descripción</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result && mysqli_num_rows($result) > 0) {
                            while($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row["id"] . "</td>";
                                echo "<td>" . htmlspecialchars($row["titulo"]) . "</td>";
                                echo "<td>" . htmlspecialchars(substr($row["descripcion"], 0, 100)) . (strlen($row["descripcion"]) > 100 ? '...' : '') . "</td>";
                                echo "<td>";
                                echo '<a href="update_servicio.php?id=' . $row["id"] . '" class="btn btn-primary btn-sm">✏️ Editar</a> ';
                                echo '<a href="read_servicios.php?delete_id=' . $row["id"] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'¿Estás seguro de que quieres eliminar este servicio?\');">🗑️ Eliminar</a>';
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan=\"4\" class=\"text-center\">No hay servicios registrados.</td></tr>";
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
