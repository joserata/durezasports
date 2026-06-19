<?php
require_once 'conexion.php';

$sql = "INSERT INTO prendas (id, imagen, nombre, descripcion, precio, deporte, tipo) VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {
    $nombre = 'prueba';
    $descripcion = NULL;
    $precio = 1000;
    $deporte = 1;
    $tipo = NULL;

    mysqli_stmt_bind_param($stmt, "isssiis", $id, $imagen, $nombre, $descripcion, $precio, $deporte, $tipo);

    echo "Iniciando inserción...\n";

    for ($i = 24; $i <= 81; $i++) {
        $id = $i;
        $imagen = "images/" . $i . ".jpeg";
        
        if (mysqli_stmt_execute($stmt)) {
            printf("Registro insertado con ID: %d\n", $id);
        } else {
            printf("Error al insertar ID %d: %s\n", $id, mysqli_stmt_error($stmt));
        }
    }

    echo "Inserción completada.\n";
    mysqli_stmt_close($stmt);
} else {
    echo "Error al preparar la consulta: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
