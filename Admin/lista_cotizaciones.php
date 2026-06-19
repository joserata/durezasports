<?php

session_start();

include '../conexion.php';
include '../header.php';

$sql = "
SELECT
c.*,
p.nombre,
p.imagen
FROM cotizaciones c
LEFT JOIN prendas p
ON p.id = c.prenda_id
ORDER BY c.id DESC
";

$result = mysqli_query($conn,$sql);

?>

<div class="admin-wrapper">

<?php include 'sidebar.php'; ?>

<div class="admin-content">

<div class="container-fluid">

<h3 class="mb-4">
Cotizaciones Recibidas
</h3>

<div class="table-responsive">

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Imagen</th>
<th>Prenda</th>
<th>Telefono</th>
<th>Correo</th>
<th>Cantidad</th>
<th>Estado</th>
<th>Fecha</th>
<th>Acciones</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td>

<?php if(!empty($row['imagen'])){ ?>

<img
src="../<?php echo $row['imagen']; ?>"
style="width:80px;height:80px;object-fit:cover;">

<?php } ?>

</td>

<td>
<?php echo htmlspecialchars($row['nombre']); ?>
</td>

<td>
<?php echo htmlspecialchars($row['telefono']); ?>
</td>

<td>
<?php echo htmlspecialchars($row['correo']); ?>
</td>

<td>
<?php echo $row['cantidad']; ?>
</td>

<td>

<span class="badge bg-primary">
<?php echo $row['estado']; ?>
</span>

</td>

<td>
<?php echo $row['fecha']; ?>
</td>

<td>

<a
href="update_cotizacion.php?id=<?php echo $row['id']; ?>"
class="btn btn-warning btn-sm">

Editar

</a>

<a
href="delete_cotizacion.php?id=<?php echo $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Eliminar cotización?')">

Eliminar

</a>
<a href="generar_cotizacion.php?id=<?php echo $row['id']; ?>"
class="btn btn-success btn-sm">
PDF
</a>

<a href="enviar_cotizacion_correo.php?id=<?php echo $row['id']; ?>"
class="btn btn-primary btn-sm">
Enviar Correo
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<?php include '../footer.php'; ?>