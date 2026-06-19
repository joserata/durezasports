<?php

include '../conexion.php';

$id = intval($_GET['id']);

if(isset($_POST['guardar'])){

$telefono = $_POST['telefono'];
$correo = $_POST['correo'];
$cantidad = $_POST['cantidad'];
$estado = $_POST['estado'];

$stmt = mysqli_prepare(
$conn,
"UPDATE cotizaciones
SET telefono=?,
correo=?,
cantidad=?,
estado=?
WHERE id=?"
);

mysqli_stmt_bind_param(
$stmt,
"ssisi",
$telefono,
$correo,
$cantidad,
$estado,
$id
);

mysqli_stmt_execute($stmt);

header("Location: lista_cotizaciones.php");
exit;

}

$result = mysqli_query(
$conn,
"SELECT * FROM cotizaciones
WHERE id=$id"
);

$row = mysqli_fetch_assoc($result);

include '../header.php';

?>

<div class="container mt-4">

<h3>Editar Cotización</h3>

<form method="post">

<div class="mb-3">

<label>Telefono</label>

<input
type="text"
name="telefono"
class="form-control"
value="<?php echo $row['telefono']; ?>">

</div>

<div class="mb-3">

<label>Correo</label>

<input
type="email"
name="correo"
class="form-control"
value="<?php echo $row['correo']; ?>">

</div>

<div class="mb-3">

<label>Cantidad</label>

<input
type="number"
name="cantidad"
class="form-control"
value="<?php echo $row['cantidad']; ?>">

</div>

<div class="mb-3">

<label>Estado</label>

<select
name="estado"
class="form-control">

<option <?php if($row['estado']=='Pendiente') echo 'selected'; ?>>
Pendiente
</option>

<option <?php if($row['estado']=='Contactado') echo 'selected'; ?>>
Contactado
</option>

<option <?php if($row['estado']=='Cotizado') echo 'selected'; ?>>
Cotizado
</option>

<option <?php if($row['estado']=='Cerrado') echo 'selected'; ?>>
Cerrado
</option>

</select>

</div>

<button
name="guardar"
class="btn btn-success">

Guardar

</button>

<a
href="lista_cotizaciones.php"
class="btn btn-secondary">

Volver

</a>

</form>

</div>

<?php include '../footer.php'; ?>