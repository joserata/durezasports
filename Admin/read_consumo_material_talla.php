<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
    header("Location: /");
    exit;
}
include '../conexion.php';

// Consulta corregida con los nombres reales de tus tablas
$sql = "SELECT c.id, 
               p.nombre AS nombre_prenda, 
               t.talla AS nombre_talla, 
               mp.nombre AS nombre_materia_prima, 
               c.insumos,
               c.cantidad
        FROM consumo_material_talla c
        JOIN prendas p ON c.id_prenda = p.id
        JOIN tallas t ON c.id_talla = t.id
        JOIN materiasprimas mp ON c.id_materia_prima = mp.id";

$result = mysqli_query($conn, $sql);

// Validar si la consulta falló
if (!$result) {
    die("Error en la consulta: " . mysqli_error($conn));
}

include '../header.php';
?>

<div class="admin-wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="container">
            <h1 class="mt-4">Listado de Consumo de Material por Talla</h1>
            <a href="create_consumo_material_talla.php" class="btn btn-success mb-3">&#10133; Crear Nuevo Consumo</a>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>ID</th>
                            <th>Prenda</th>
                            <th>Talla</th>
                            <th>Materia Prima</th>
                            <th>Insumos</th>
                            <th>Cantidad</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $row["id"] . "</td>";
                                echo "<td>" . htmlspecialchars($row["nombre_prenda"]) . "</td>";
                                echo "<td>" . htmlspecialchars($row["nombre_talla"]) . "</td>";
                                echo "<td>" . htmlspecialchars($row["nombre_materia_prima"]) . "</td>";
                                echo "<td>" . (!empty($row["insumos"]) ? htmlspecialchars($row["insumos"]) : "—") . "</td>";
                                echo "<td>" . htmlspecialchars($row["cantidad"]) . "</td>";
                                echo "<td>";
                                echo '<a href="update_consumo_material_talla.php?id=' . $row["id"] . '" class="btn btn-primary btn-sm">&#9998; Editar</a> ';
                                echo '<a href="delete_consumo_material_talla.php?id=' . $row["id"] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'¿Estás seguro de que quieres eliminar este consumo?\');">&#128465; Eliminar</a>';
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan=\"7\" class=\"text-center\">No hay consumos de material por talla registrados.</td></tr>";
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