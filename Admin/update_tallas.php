<?php
include '..\conexion.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    die("ID de talla no especificado.");
}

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

    $sql = "UPDATE tallas SET prenda_id = ?, talla = ?, pecho = ?, largo = ?, manga = ?, espalda = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "isdddii", $prenda_id, $talla, $pecho, $largo, $manga, $espalda, $id);

    if (mysqli_stmt_execute($stmt)) {
        $message = "Talla actualizada exitosamente.";
        $message_type = "success";
    } else {
        $message = "Error al actualizar talla: " . mysqli_error($conn);
        $message_type = "danger";
    }
    mysqli_stmt_close($stmt);
    // After POST, we still need to fetch the talla's data to display in the form
    $sql = "SELECT prenda_id, talla, pecho, largo, manga, espalda FROM tallas WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $talla = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

} else {
    // Fetch the existing data for the form
    $sql = "SELECT prenda_id, talla, pecho, largo, manga, espalda FROM tallas WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $talla = mysqli_fetch_assoc($result);

    if (!$talla) {
        die("Talla no encontrada.");
    }
    mysqli_stmt_close($stmt);
}
?>

<?php include '..\header.php'; ?>

<div class="admin-wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="container mt-4">
            <h1>Editar Talla</h1>
            <?php if (isset($message)): ?>
                <div class="alert alert-<?php echo $message_type; ?>" role="alert">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            <form action="update_tallas.php?id=<?php echo $id; ?>" method="post">
                <div class="form-group">
                    <label for="prenda_id">Prenda:</label>
                    <select class="form-control" id="prenda_id" name="prenda_id" required>
                        <option value="">-- Seleccionar Prenda --</option>
                        <?php
                        if ($prendas_result && mysqli_num_rows($prendas_result) > 0) {
                            mysqli_data_seek($prendas_result, 0); // Reset pointer
                            while($row = mysqli_fetch_assoc($prendas_result)) {
                                $selected = ($row['id'] == $talla['prenda_id']) ? 'selected' : '';
                                echo "<option value=\"" . $row["id"] . "\" " . $selected . ">" . $row["nombre"] . "</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="talla">Nombre de la Talla:</label>
                    <input type="text" class="form-control" id="talla" name="talla" value="<?php echo htmlspecialchars($talla['talla']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="pecho">Pecho:</label>
                    <input type="number" step="0.01" class="form-control" id="pecho" name="pecho" value="<?php echo htmlspecialchars($talla['pecho']); ?>">
                </div>
                <div class="form-group">
                    <label for="largo">Largo:</label>
                    <input type="number" step="0.01" class="form-control" id="largo" name="largo" value="<?php echo htmlspecialchars($talla['largo']); ?>">
                </div>
                <div class="form-group">
                    <label for="manga">Manga:</label>
                    <input type="number" step="0.01" class="form-control" id="manga" name="manga" value="<?php echo htmlspecialchars($talla['manga']); ?>">
                </div>
                <div class="form-group">
                    <label for="espalda">Espalda:</label>
                    <input type="number" step="0.01" class="form-control" id="espalda" name="espalda" value="<?php echo htmlspecialchars($talla['espalda']); ?>">
                </div>
                <button type="submit" class="btn btn-primary">Actualizar Talla</button>
            </form>
            <br>
            <a href="read_tallas.php" class="btn btn-secondary">Volver al Listado</a>
        </div>
    </div>
</div>

<?php 
if ($conn) {
    mysqli_close($conn);
}
include '..\footer.php'; 
?>