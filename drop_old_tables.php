<?php
require 'conexion.php';

header('Content-Type: text/html; charset=utf-8');

echo "<h1>Eliminar Tablas Antiguas</h1>";

$sql = "
DROP TABLE IF EXISTS `consumo_material_talla`;
DROP TABLE IF EXISTS `materiales`;
";

echo "<p>Ejecutando script para eliminar las tablas: `consumo_material_talla` y `materiales`...</p>";

if (mysqli_multi_query($conn, $sql)) {
    // To clear the results from the buffer
    while (mysqli_next_result($conn)) {;}
    echo "<p style='color:green; font-weight:bold;'>¡Éxito! Las tablas han sido eliminadas o no existían.</p>";
} else {
    echo "<p style='color:red; font-weight:bold;'>Error al eliminar las tablas: " . mysqli_error($conn) . "</p>";
}

mysqli_close($conn);

echo "<hr>";
echo "<p><b>Siguientes pasos:</b></p>";
echo "<ol>";
echo "<li>Ahora puedes cerrar esta pestaña.</li>";
echo "<li>Continuaremos con la reestructuración.</li>";
echo "</ol>";

?>
