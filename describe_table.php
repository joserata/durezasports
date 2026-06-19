<?php
require 'conexion.php';

header('Content-Type: text/html; charset=utf-8');

echo "<h1>Describir Tabla</h1>";

$table_name = isset($_GET['table']) ? $_GET['table'] : '';

if (empty($table_name)) {
    echo "<p style='color:red;'>Por favor, especifica el nombre de la tabla en la URL (ej: ?table=prendas).</p>";
} else {
    $sql = "DESCRIBE `" . mysqli_real_escape_string($conn, $table_name) . "`";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        if (mysqli_num_rows($result) > 0) {
            echo "<h2>Estructura de la tabla: " . htmlspecialchars($table_name) . "</h2>";
            echo "<table border='1'>";
            echo "<thead><tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Clave</th><th>Por Defecto</th><th>Extra</th></tr></thead>";
            echo "<tbody>";
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
                echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
                echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
                echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
                echo "<td>" . htmlspecialchars($row['Default']) . "</td>";
                echo "<td>" . htmlspecialchars($row['Extra']) . "</td>";
                echo "</tr>";
            }
            echo "</tbody>";
            echo "</table>";
        } else {
            echo "<p style='color:orange;'>La tabla '" . htmlspecialchars($table_name) . "' no existe o no tiene columnas.</p>";
        }
    } else {
        echo "<p style='color:red;'>Error al describir la tabla: " . mysqli_error($conn) . "</p>";
    }
}

mysqli_close($conn);
?>
