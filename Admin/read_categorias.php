<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
    header("Location: /");
    exit;
}

include '../conexion.php';

// ELIMINAR CATEGORÍA
if (isset($_GET['delete_id'])) {
    $id_a_eliminar = $_GET['delete_id'];

    $sql_delete = "DELETE FROM categorias WHERE id = ?";
    if ($stmt_delete = mysqli_prepare($conn, $sql_delete)) {
        mysqli_stmt_bind_param($stmt_delete, "i", $id_a_eliminar);

        if (mysqli_stmt_execute($stmt_delete)) {
            header("Location: read_categorias.php?status=deleted");
            exit();
        }

        mysqli_stmt_close($stmt_delete);
    }
}

// LISTAR
$sql = "SELECT id, nom_categoria, descripcion FROM categorias";
$result = mysqli_query($conn, $sql);

include '../header.php';
?>

<div class="admin-wrapper">
    <?php include 'sidebar.php'; ?>

    <div class="admin-content">
        <div class="container">

            <h1 class="mt-4">Gestionar Categorías</h1>

            <a href="create_categoria.php" class="btn btn-success mb-3">
                ➕ Crear Nueva Categoría
            </a>

            <?php
            if (isset($_GET['status'])) {
                if ($_GET['status'] == 'deleted') {
                    echo '<div class="alert alert-danger">Categoría eliminada exitosamente.</div>';
                }
                if ($_GET['status'] == 'created') {
                    echo '<div class="alert alert-success">Categoría creada exitosamente.</div>';
                }
                if ($_GET['status'] == 'updated') {
                    echo '<div class="alert alert-info">Categoría actualizada exitosamente.</div>';
                }
            }
            ?>

            <div class="table-responsive">
                <table class="table table-striped table-hover">

                    <thead class="thead-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row['id'] . "</td>";
                                echo "<td>" . htmlspecialchars($row['nom_categoria']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['descripcion']) . "</td>";

                                echo "<td>";

                                echo '<a href="update_categoria.php?id=' . $row['id'] . '" class="btn btn-primary btn-sm">✏️ Editar</a> ';

                                echo '<a href="read_categorias.php?delete_id=' . $row['id'] . '" 
                                class="btn btn-danger btn-sm"
                                onclick="return confirm(\'¿Estás seguro de eliminar esta categoría?\');">
                                🗑️ Eliminar</a>';

                                echo "</td>";

                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='text-center'>No hay categorías registradas.</td></tr>";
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