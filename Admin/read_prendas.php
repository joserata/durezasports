<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
    header("Location: /");
    exit;
}

include '../conexion.php';

$sql = "SELECT id, nombre, descripcion, imagen, precio FROM prendas";
$result = mysqli_query($conn, $sql);
?>

<?php include '../header.php'; ?>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

<style>

body{
background-color:#f4f6f9;
}

.page-title{
font-weight:600;
color:#333;
}

.table-card{
border-radius:12px;
box-shadow:0 6px 20px rgba(0,0,0,.08);
border:none;
}

.prenda-img{
width:60px;
height:60px;
object-fit:cover;
border-radius:8px;
border:1px solid #ddd;
}

.btn-soft{
background-color:#e9ecef;
color:#333;
border-radius:6px;
margin-bottom:5px;
}

.btn-soft:hover{
background-color:#dee2e6;
}

.precio{
font-weight:600;
color:#198754;
}

.btn-xs{
padding:2px 6px;
font-size:12px;
line-height:1.2;
}

.acciones{
white-space:nowrap;
}

/* NUEVO: control de descripción */

.descripcion-corta{
max-width:300px;
white-space:nowrap;
overflow:hidden;
text-overflow:ellipsis;
font-size:14px;
color:#555;
}

</style>

<div class="admin-wrapper">

<?php include 'sidebar.php'; ?>

<div class="admin-content">

<div class="container-fluid mt-4">

<!-- Encabezado -->

<div class="d-flex justify-content-between align-items-center mb-4">
<h3 class="page-title">👕 Gestión de Prendas</h3>

<a href="create_prendas.php" class="btn btn-primary">
+ Nueva Prenda
</a>
</div>

<!-- Tabla -->

<div class="card table-card">

<div class="card-body">

<div class="table-responsive">

<table id="tablaPrendas" class="table table-striped align-middle nowrap" style="width:100%">

<thead>

<tr>
<th>ID</th>
<th>Nombre</th>
<th>Descripción</th>
<th>Precio</th>
<th>Imagen</th>
<th>Acciones</th>
</tr>

</thead>

<tbody>

<?php while ($row = mysqli_fetch_assoc($result)): ?>

<tr>

<td><?= $row['id'] ?></td>

<td>
<strong><?= htmlspecialchars($row['nombre']) ?></strong>
</td>

<td>
<div class="descripcion-corta" title="<?= htmlspecialchars($row['descripcion']) ?>">
<?= htmlspecialchars($row['descripcion']) ?>
</div>
</td>

<td class="precio">
$ <?= number_format($row['precio'], 0, ',', '.') ?>
</td>

<td class="text-center">

<?php if ($row['imagen']): ?>

<img src="../<?= $row['imagen'] ?>" class="prenda-img">

<?php else: ?>

<span class="text-muted">Sin imagen</span>

<?php endif; ?>

</td>

<td class="text-center acciones">

<a href="update_prendas.php?id=<?= $row['id'] ?>"
class="btn btn-soft btn-xs mb-1">
✏️
</a>

<br>

<a href="delete_prendas.php?id=<?= $row['id'] ?>"
class="btn btn-danger btn-xs"
onclick="return confirm('¿Deseas eliminar esta prenda?');">
🗑️
</a>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</div>

</div>

<?php mysqli_close($conn); ?>

<?php include '../footer.php'; ?>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

<script>

$(document).ready(function(){

$('#tablaPrendas').DataTable({

responsive:true,

pageLength:10,

lengthMenu:[5,10,25,50,100],

language:{
url:"https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
},

columnDefs:[
{orderable:false,targets:[4,5]}
]

});

});

</script>