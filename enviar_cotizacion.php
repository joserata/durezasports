<?php

include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: catalogo.php');
    exit;
}

$prenda_id = intval($_POST['prenda_id']);
$telefono  = trim($_POST['telefono']);
$correo    = trim($_POST['correo']);
$cantidad  = intval($_POST['cantidad']);

if (
    empty($prenda_id) ||
    empty($telefono) ||
    empty($correo)
) {

    die("Datos incompletos.");

}

$sql = "INSERT INTO cotizaciones
(
    prenda_id,
    telefono,
    correo,
    cantidad
)
VALUES
(
    ?,
    ?,
    ?,
    ?
)";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "issi",
    $prenda_id,
    $telefono,
    $correo,
    $cantidad
);

if(mysqli_stmt_execute($stmt)){

    $mensaje = "Su solicitud fue enviada correctamente.";

}else{

    $mensaje = "Ocurrió un error al guardar la solicitud.";

}

mysqli_stmt_close($stmt);

?>
<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Cotización enviada</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="row justify-content-center">

<div class="col-md-6">

<div class="card shadow">

<div class="card-body text-center">

<h3 class="mb-4">
Dureza Sports
</h3>

<p>
<?php echo $mensaje; ?>
</p>

<a href="catalogo.php" class="btn btn-dark">
Volver al catálogo
</a>

</div>

</div>

</div>

</div>

</div>

</body>

</html>