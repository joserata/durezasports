<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: /");
    exit;
}

include '../conexion.php';

$id_prenda = $_GET['id'] ?? null;

if (!$id_prenda) {
    die("ID de prenda no especificado.");
}

/* =========================
   PROCESAR FORMULARIO
========================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$descripcion = trim($_POST['descripcion']);
$precio = floatval($_POST['precio']);
$deporte = intval($_POST['deporte']);
$tipo = trim($_POST['tipo']);

/* =========================
   OBTENER DATOS ACTUALES
========================= */

$sql = "SELECT imagen FROM prendas WHERE id = ?";
$stmt = mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt,"i",$id_prenda);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$actual = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if(!$actual){
die("Prenda no encontrada.");
}

$imagen_final = $actual['imagen'];

/* =========================
   PROCESAR NUEVA IMAGEN
========================= */

if(!empty($_FILES['imagen']['name'])){

$permitidas = ['jpg','jpeg','png','webp'];
$extension = strtolower(pathinfo($_FILES['imagen']['name'],PATHINFO_EXTENSION));

if(!in_array($extension,$permitidas)){
$error="Formato de imagen no permitido.";
}
elseif($_FILES['imagen']['size'] > 2*1024*1024){
$error="La imagen supera los 2MB.";
}
else{

$newFileName = uniqid().'.'.$extension;
$uploadDir = __DIR__.'/../images/';
$dest_path = $uploadDir.$newFileName;

if(move_uploaded_file($_FILES['imagen']['tmp_name'],$dest_path)){

if(!empty($imagen_final) && file_exists("../".$imagen_final)){
unlink("../".$imagen_final);
}

$imagen_final = "images/".$newFileName;

}

}

}

/* =========================
   UPDATE
========================= */

if(!isset($error)){

$sql = "UPDATE prendas 
SET imagen=?, descripcion=?, precio=?, deporte=?, tipo=? 
WHERE id=?";

$stmt = mysqli_prepare($conn,$sql);

mysqli_stmt_bind_param(
$stmt,
"ssdisi",
$imagen_final,
$descripcion,
$precio,
$deporte,
$tipo,
$id_prenda
);

if(mysqli_stmt_execute($stmt)){

$message="Prenda actualizada correctamente.";
$message_type="success";

}else{

$message="Error al actualizar: ".mysqli_error($conn);
$message_type="danger";

}

mysqli_stmt_close($stmt);

}else{

$message=$error;
$message_type="danger";

}

}

/* =========================
   CARGAR DATOS PREVIOS
========================= */

$sql = "SELECT * FROM prendas WHERE id=?";
$stmt = mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt,"i",$id_prenda);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$prenda = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if(!$prenda){
die("Prenda no encontrada.");
}

/* =========================
   CARGAR DEPORTES
========================= */

$sql = "SELECT id,deporte FROM deportes ORDER BY deporte ASC";
$result_deportes = mysqli_query($conn,$sql);

?>

<?php include '../header.php'; ?>

<div class="admin-wrapper">

<?php include 'sidebar.php'; ?>

<div class="admin-content">

<div class="container mt-4">

<h3>Editar Prenda</h3>

<?php if(isset($message)){ ?>

<div class="alert alert-<?php echo $message_type; ?>">
<?php echo $message; ?>
</div>

<?php } ?>

<form method="post" enctype="multipart/form-data">

<div class="mb-3">
<label>Referencia</label>
<input type="text" class="form-control"
value="<?php echo htmlspecialchars($prenda['referencia']); ?>"
readonly>
</div>

<div class="mb-3">
<label>Nombre</label>
<input type="text" class="form-control"
value="<?php echo htmlspecialchars($prenda['nombre']); ?>"
readonly>
</div>

<div class="mb-3">
<label>Descripción</label>
<textarea name="descripcion" class="form-control" rows="3"><?php
echo htmlspecialchars($prenda['descripcion']);
?></textarea>
</div>

<div class="mb-3">
<label>Precio</label>
<input type="number" step="0.01" name="precio"
class="form-control"
value="<?php echo $prenda['precio']; ?>" required>
</div>

<div class="mb-3">
<label>Deporte</label>

<select name="deporte" class="form-control">

<option value="">Seleccione deporte</option>

<?php while($dep = mysqli_fetch_assoc($result_deportes)){ ?>

<option value="<?php echo $dep['id']; ?>"
<?php echo ($dep['id']==$prenda['deporte'])?'selected':''; ?>>

<?php echo htmlspecialchars($dep['deporte']); ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">
<label>Tipo</label>
<input type="text"
name="tipo"
class="form-control"
value="<?php echo htmlspecialchars($prenda['tipo']); ?>">
</div>

<div class="mb-3">

<label>Imagen actual</label><br>

<?php if($prenda['imagen']){ ?>

<img src="../<?php echo $prenda['imagen']; ?>"
style="max-width:150px"
class="img-thumbnail">

<?php }else{ ?>

<span class="text-muted">Sin imagen</span>

<?php } ?>

</div>

<div class="mb-4">

<label>Cambiar imagen</label>

<input type="file"
name="imagen"
class="form-control"
accept="image/*">

<small class="text-muted">
Opcional · JPG, PNG o WEBP · Máx 2MB
</small>

</div>

<button class="btn btn-primary">
Actualizar Prenda
</button>

<a href="read_prendas.php"
class="btn btn-secondary ms-2">
Volver
</a>

</form>

</div>

</div>

</div>

<?php mysqli_close($conn); ?>

<?php include '../footer.php'; ?>