<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /");
    exit;
}

include '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$descripcion = $_POST['descripcion'];
$precio = $_POST['precio'];
$deporte = $_POST['deporte'];
$tipo = $_POST['tipo'];

$imagen = '';

if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {

$fileTmpPath = $_FILES['imagen']['tmp_name'];
$fileName = $_FILES['imagen']['name'];
$fileNameCmps = explode(".", $fileName);
$fileExtension = strtolower(end($fileNameCmps));

$newFileName = uniqid().'.'.$fileExtension;

$uploadFileDir = __DIR__.'/../images/';
$dest_path = $uploadFileDir.$newFileName;

if(move_uploaded_file($fileTmpPath,$dest_path)){
$imagen = 'images/'.$newFileName;
}

}

$sql = "INSERT INTO prendas 
(imagen, descripcion, precio, deporte, fecha_creacion, tipo) 
VALUES (?,?,?,?,NOW(),?)";

$stmt = mysqli_prepare($conn,$sql);

mysqli_stmt_bind_param(
$stmt,
"ssdss",
$imagen,
$descripcion,
$precio,
$deporte,
$tipo
);

if(mysqli_stmt_execute($stmt)){

$id = mysqli_insert_id($conn);

$referencia = "Durezaref".$id;
$nombre = "Diseño deportivo D".$id;

$sql2 = "UPDATE prendas 
SET referencia=?, nombre=? 
WHERE id=?";

$stmt2 = mysqli_prepare($conn,$sql2);

mysqli_stmt_bind_param($stmt2,"ssi",$referencia,$nombre,$id);

mysqli_stmt_execute($stmt2);

mysqli_stmt_close($stmt2);
$codigo_unico = 'PRE' . str_pad($id, 6, '0', STR_PAD_LEFT);

if (!file_exists('../qr')) {
    mkdir('../qr', 0755, true);
}

$urlDetalle = "https://durezasports.com/detalle_uniforme.php?id=" . $id;

$archivo_qr = "../qr/prenda_" . $id . ".png";

$apiQr =
"https://api.qrserver.com/v1/create-qr-code/?size=300x300&data="
. urlencode($urlDetalle);

file_put_contents(
    $archivo_qr,
    file_get_contents($apiQr)
);

$ruta_qr_db = "qr/prenda_" . $id . ".png";

$stmtQR = mysqli_prepare(
    $conn,
    "UPDATE prendas
     SET codigo_qr=?,
         codigo_unico=?
     WHERE id=?"
);

mysqli_stmt_bind_param(
    $stmtQR,
    "ssi",
    $ruta_qr_db,
    $codigo_unico,
    $id
);

mysqli_stmt_execute($stmtQR);
mysqli_stmt_close($stmtQR);
$message="Prenda creada correctamente";
$message_type="success";

}else{

$message="Error: ".mysqli_error($conn);
$message_type="danger";

}

mysqli_stmt_close($stmt);

}
?>

<?php include '../header.php'; ?>

<div class="admin-wrapper">

<?php include 'sidebar.php'; ?>

<div class="admin-content">

<div class="container mt-4">

<h3>Crear Prenda</h3>

<?php if(isset($message)){ ?>

<div class="alert alert-<?php echo $message_type; ?>">
<?php echo $message; ?>
</div>

<?php } ?>

<form method="post" enctype="multipart/form-data">

<div class="mb-3">
<label>Descripción</label>
<textarea name="descripcion" class="form-control"></textarea>
</div>

<div class="mb-3">
<label>Precio</label>
<input type="number" step="0.01" name="precio" class="form-control" required>
</div>

<div class="mb-3">
<label>Deporte</label>
<input type="text" name="deporte" class="form-control">
</div>

<div class="mb-3">
<label>Tipo</label>
<input type="text" name="tipo" class="form-control">
</div>

<div class="mb-3">
<label>Imagen</label>
<input type="file" name="imagen" class="form-control">
</div>

<button type="submit" class="btn btn-primary">
Guardar Prenda
</button>

<a href="read_prendas.php" class="btn btn-secondary">
Volver
</a>

</form>

</div>

</div>

</div>

<?php include '../footer.php'; ?>