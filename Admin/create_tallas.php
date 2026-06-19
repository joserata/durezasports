<?php
include '..\conexion.php';

// Fetch prendas for dropdown
$prendas_query = "SELECT id, nombre FROM prendas";
$prendas_result = mysqli_query($conn, $prendas_query);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prenda_id = $_POST['prenda_id'];
    $talla = $_POST['talla'];
    $pecho = $_POST['pecho'];
    $largo = $_POST['largo'];
    $manga = $_POST['manga'];
    $espalda = $_POST['espalda'];

    $sql = "INSERT INTO tallas (prenda_id, talla, pecho, largo, manga, espalda) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    // Assuming prenda_id, espalda are integers, and the rest are doubles/floats or strings
    mysqli_stmt_bind_param($stmt, "isdddi", $prenda_id, $talla, $pecho, $largo, $manga, $espalda);

    if (mysqli_stmt_execute($stmt)) {
        $message = "Talla creada exitosamente.";
        $message_type = "success";
    } else {
        $message = "Error al crear talla: " . mysqli_error($conn);
        $message_type = "danger";
    }
    mysqli_stmt_close($stmt);
}
?>

<?php include '..\header.php'; ?>

<div class="admin-wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="container mt-4">
            <h1>Crear Nueva Talla</h1>
            <?php if (isset($message)): ?>
                <div class="alert alert-<?php echo $message_type; ?>" role="alert">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            <form action="create_tallas.php" method="post">
                <div class="form-group">
                    <label for="prenda_id">Prenda:</label>
                    <select class="form-control" id="prenda_id" name="prenda_id" required>
                        <option value="">-- Seleccionar Prenda --</option>
                        <?php
                        if ($prendas_result && mysqli_num_rows($prendas_result) > 0) {
                            while($row = mysqli_fetch_assoc($prendas_result)) {
                                echo "<option value=\"" . $row["id"] . "\">" . $row["nombre"] . "</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="talla">Nombre de la Talla:</label>
                    <input type="text" class="form-control" id="talla" name="talla" required>
                </div>
                <div class="form-group">
                    <label for="pecho">Pecho:</label>
                    <input type="number" step="0.01" class="form-control" id="pecho" name="pecho">
                </div>
                <div class="form-group">
                    <label for="largo">Largo:</label>
                    <input type="number" step="0.01" class="form-control" id="largo" name="largo">
                </div>
                <div class="form-group">
                    <label for="manga">Manga:</label>
                    <input type="number" step="0.01" class="form-control" id="manga" name="manga">
                </div>
                <div class="form-group">
                    <label for="espalda">Espalda:</label>
                    <input type="number" step="0.01" class="form-control" id="espalda" name="espalda">
                </div>
                <button type="submit" class="btn btn-primary">Crear Talla</button>
            </form>
            <br>
            <a href="read_tallas.php" class="btn btn-secondary">Ver Tallas</a>
        </div>
    </div>
</div>

<?php 
if ($conn) {
    mysqli_close($conn);
}
include '..\footer.php'; 
?>