<?php

include '../conexion.php';

$id = intval($_GET['id']);

mysqli_query(
$conn,
"DELETE FROM cotizaciones
WHERE id=$id"
);

header("Location: lista_cotizaciones.php");
exit;