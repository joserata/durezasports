<?php
include 'conexion.php';

$sql = "ALTER TABLE detallepedidos ADD COLUMN talla_id INT NULL AFTER prenda_id;";

if (mysqli_query($conn, $sql)) {
    echo "Columna talla_id agregada exitosamente a la tabla detallepedidos.";
} else {
    echo "Error al agregar columna: " . mysqli_error($conn);
}

mysqli_close($conn);
?>