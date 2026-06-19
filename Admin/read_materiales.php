<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
    header("Location: /");
    exit;
}
include '../conexion.php';

// Consultar las materias primas
$sql = "SELECT id, nombre, descripcion, unidad_medida, cantidad_actual, cantidad_minima, fecha_actualizacion 
        FROM materiasprimas";
$result = mysqli_query($conn, $sql);
?>

<?php include '../header.php'; ?>

<div class="admin-wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="container mt-4">
            <h1>Listado de Materias Primas</h1>
            <a href="create_materiales.php" class="btn btn-primary mb-3">Crear Nueva Materia Prima</a>
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Unidad de Medida</th>
                        <th>Cantidad Actual</th>
                        <th>Cantidad Mínima</th>
                        <th>Última Actualización</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result && mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
                            echo "<td>" . htmlspecialchars($row["nombre"]) . "</td>";
                            echo "<td>" . htmlspecialchars($row["descripcion"]) . "</td>";
                            echo "<td>" . htmlspecialchars($row["unidad_medida"]) . "</td>";
                            echo "<td>" . htmlspecialchars($row["cantidad_actual"]) . "</td>";
                            echo "<td>" . htmlspecialchars($row["cantidad_minima"]) . "</td>";
                            echo "<td>" . htmlspecialchars($row["fecha_actualizacion"]) . "</td>";
                            echo "<td>";
                            echo "<a href=\"update_materiasprimas.php?id=" . $row["id"] . "\" class=\"btn btn-warning btn-sm me-2\">Editar</a>";
                            echo "<a href=\"delete_materiasprimas.php?id=" . $row["id"] . "\" class=\"btn btn-danger btn-sm\" onclick=\"return confirm('¿Estás seguro de que quieres eliminar esta materia prima?');\">Eliminar</a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan=\"8\" class=\"text-center\">No hay materias primas registradas.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php 
mysqli_close($conn); 
include '../footer.php'; 
?>
