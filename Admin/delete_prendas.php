<?php
include '../conexion.php'; // mejor usar / en lugar de \

$id_prenda = $_GET['id'] ?? null;

if (!$id_prenda) {
    die("ID de prenda no especificado.");
}

// --- 1. Obtener la imagen ---
$sqlSelect = "SELECT imagen FROM prendas WHERE id = ?";
$stmtSelect = mysqli_prepare($conn, $sqlSelect);

if (!$stmtSelect) {
    die("Error en la consulta SELECT: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmtSelect, "i", $id_prenda);
mysqli_stmt_execute($stmtSelect);
mysqli_stmt_bind_result($stmtSelect, $imagen);
mysqli_stmt_fetch($stmtSelect);
mysqli_stmt_close($stmtSelect);

// --- 2. Eliminar la prenda ---
$sqlDelete = "DELETE FROM prendas WHERE id = ?";
$stmtDelete = mysqli_prepare($conn, $sqlDelete);

if (!$stmtDelete) {
    die("Error en la consulta DELETE: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmtDelete, "i", $id_prenda);

if (mysqli_stmt_execute($stmtDelete)) {
    // --- 3. Borrar imagen física ---
    if (!empty($imagen)) {
        $rutaImagen = __DIR__ . '/../' . $imagen; // ../images/archivo.jpg
        if (file_exists($rutaImagen)) {
            unlink($rutaImagen);
        }
    }
    echo "✅ Prenda eliminada exitosamente.";
} else {
    echo "❌ Error al eliminar prenda: " . mysqli_error($conn);
}

mysqli_stmt_close($stmtDelete);
mysqli_close($conn);

echo "<br><a href=\"read_prendas.php\">Volver al Listado de Prendas</a>";
?>
