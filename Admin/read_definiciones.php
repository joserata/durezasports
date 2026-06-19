<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
    header("Location: /");
    exit;
}
include '../conexion.php';

$sql = "SELECT * FROM definiciones";
$result = mysqli_query($conn, $sql);

?>

<?php include '..\header.php'; ?>

<div class="admin-wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="container mt-4">
            <?php 
            if (isset($_SESSION['message'])): ?>
                <div class="alert alert-<?php echo $_SESSION['message_type']; ?>" role="alert">
                    <?php 
                        echo $_SESSION['message']; 
                        unset($_SESSION['message']);
                        unset($_SESSION['message_type']);
                    ?>
                </div>
            <?php endif; ?>
            <h1>Listado de Definiciones</h1>
            <a href="create_definiciones.php" class="btn btn-primary mb-3">Crear Nueva Definición</a>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Término</th>
                        <th>Definición</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result && mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            echo "<tr>";
                            echo "<td>" . $row["id"] . "</td>";
                            echo "<td>" . $row["termino"] . "</td>";
                            echo "<td>" . $row["definicion"] . "</td>";
                            echo "<td>";
                            echo "<a href=\"update_definiciones.php?id=" . $row["id"] . "\" class=\"btn btn-sm btn-warning\">Editar</a> ";
                            echo "<a href=\"delete_definiciones.php?id=" . $row["id"] . "\" class=\"btn btn-sm btn-danger\" onclick=\"return confirm('¿Estás seguro de que quieres eliminar esta definición?');\">Eliminar</a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan=\"4\">No hay definiciones registradas.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php 
if ($conn) {
    mysqli_close($conn);
}
include '..\footer.php'; 
?>
