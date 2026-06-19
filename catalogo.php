<?php
include 'conexion.php';
include('header.php');
?>
<body>
<?php

$deportes_seleccionados = isset($_GET['deportes']) ? $_GET['deportes'] : [];
$search_query = isset($_GET['search_query']) ? $_GET['search_query'] : '';
$min_price = isset($_GET['min_price']) ? floatval($_GET['min_price']) : 0;
$max_price = isset($_GET['max_price']) ? floatval($_GET['max_price']) : 9999999;

/* CONSULTA EN ORDEN DESCENDENTE */
$sql = "SELECT * FROM prendas WHERE 1=1";

$params = [];
$types = "";

if (!empty($deportes_seleccionados)) {

    $placeholders = implode(',', array_fill(0, count($deportes_seleccionados), '?'));

    $sql .= " AND deporte IN ($placeholders)";

    foreach ($deportes_seleccionados as $deporte_id) {

        $params[] = intval($deporte_id);
        $types .= "i";
    }
}

if (!empty($search_query)) {

    $sql .= " AND (nombre LIKE ? OR descripcion LIKE ?)";

    $search_param = '%' . $search_query . '%';

    $params[] = $search_param;
    $params[] = $search_param;

    $types .= "ss";
}

if ($min_price > 0) {

    $sql .= " AND precio >= ?";

    $params[] = $min_price;
    $types .= "d";
}

if ($max_price < 9999999) {

    $sql .= " AND precio <= ?";

    $params[] = $max_price;
    $types .= "d";
}

/* MOSTRAR PRENDAS EN DESC */
$sql .= " ORDER BY id DESC";

?>

<div class="container-fluid mt-5">
<div class="row">

<div class="col-md-3">
<div class="card">
<div class="card-header">
Filtros
</div>

<div class="card-body">

<form action="catalogo.php" method="GET">

<div class="mb-3">
<label for="search_query" class="form-label">Buscar</label>
<input type="text" class="form-control" id="search_query" name="search_query" value="<?php echo htmlspecialchars($search_query); ?>" placeholder="Buscar prenda...">
</div>

<div class="mb-3">
<h5>Deportes</h5>

<?php

$sql_deportes = "SELECT id, deporte FROM deportes ORDER BY deporte ASC";
$result_deportes = $conn->query($sql_deportes);

if ($result_deportes->num_rows > 0) {

while ($row_deporte = $result_deportes->fetch_assoc()) {

$checked = in_array($row_deporte['id'], $deportes_seleccionados) ? 'checked' : '';

echo '<div class="form-check">';
echo '<input class="form-check-input" type="checkbox" name="deportes[]" value="' . htmlspecialchars($row_deporte['id']) . '" id="deporte_' . htmlspecialchars($row_deporte['id']) . '" ' . $checked . '>';
echo '<label class="form-check-label" for="deporte_' . htmlspecialchars($row_deporte['id']) . '">' . htmlspecialchars($row_deporte['deporte']) . '</label>';
echo '</div>';

}

} else {

echo '<p>No hay deportes disponibles.</p>';

}

?>

</div>

<div class="mb-3">

<h5>Precio</h5>

<div class="row">

<div class="col">
<label for="min_price" class="form-label">Mínimo</label>
<input type="number" class="form-control" id="min_price" name="min_price" value="<?php echo htmlspecialchars($min_price); ?>" min="0" step="any">
</div>

<div class="col">
<label for="max_price" class="form-label">Máximo</label>
<input type="number" class="form-control" id="max_price" name="max_price" value="<?php echo htmlspecialchars($max_price); ?>" min="0" step="any">
</div>

</div>

</div>

<button type="submit" class="btn btn-primary">Aplicar Filtros</button>

</form>

</div>
</div>
</div>


<div class="col-md-9">

<div id="prendas-container" class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4">


<div class="col">
<div class="card" style="background-color: #8B0000; color: white; min-height: 400px;">
<div class="card-body d-flex align-items-center justify-content-center">
<h5 class="card-title">Personaliza el uniforme para tu equipo</h5>
</div>

<div class="card-footer text-center">
<a href="#" class="button-small" style="background-color: black; color: white; padding: 5px 10px; border-radius: 3px; transition: background-color 0.3s;"> >> </a>
</div>

</div>
</div>


<?php

$stmt_prendas = $conn->prepare($sql);

if (!empty($params)) {

$stmt_prendas->bind_param($types, ...$params);

}

$stmt_prendas->execute();

$result_prendas = $stmt_prendas->get_result();

if ($result_prendas->num_rows > 0) {

while ($row = $result_prendas->fetch_assoc()) {

?>

<div class="col prenda-card">

<div class="card h-100">

<a href="detalle_uniforme.php?id=<?php echo $row['id']; ?>">

<img src="<?php echo htmlspecialchars($row['imagen']); ?>" 
     class="card-img-top" 
     alt="Imagen de <?php echo htmlspecialchars($row['nombre']); ?>">

</a>

<div class="card-body">

    <h5 class="card-title">
        <a href="detalle_uniforme.php?id=<?php echo $row['id']; ?>" 
           style="text-decoration:none; color:black;">
            <strong><?php echo htmlspecialchars($row['nombre']); ?></strong>
        </a>
    </h5>

   <div style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:8px;
">

    <span style="font-size:13px;color:#555;">
        Referencia: <?php echo htmlspecialchars($row['referencia']); ?>
    </span>

    <?php if(!empty($row['codigo_qr'])) { ?>
    <a href="<?php echo htmlspecialchars($row['codigo_qr']); ?>" target="_blank">
        <img
            src="<?php echo htmlspecialchars($row['codigo_qr']); ?>"
            width="55"
            height="55"
            alt="QR"
            title="Ver QR"
            style="
                border:1px solid #ddd;
                border-radius:4px;
                background:#fff;
                padding:1px;
            ">
    </a>
    <?php } ?>

</div>

    <a href="detalle_uniforme.php?id=<?php echo $row['id']; ?>" 
       style="text-decoration:none; color:inherit;">

        <p class="card-text">
            <?php echo htmlspecialchars($row['descripcion']); ?>
        </p>

    </a>

    <a href="detalle_uniforme.php?id=<?php echo $row['id']; ?>" 
       style="text-decoration:none; color:inherit;">

        <p>
            <strong>Precio: $<?php echo number_format($row['precio']); ?></strong>
        </p>

    </a>

</div>

<div class="card-footer text-center">

    <button
        class="btn btn-dark btn-sm btn-interes"
        data-bs-toggle="modal"
        data-bs-target="#modalInteres"
        data-id="<?php echo $row['id']; ?>"
        data-nombre="<?php echo htmlspecialchars($row['nombre']); ?>"
        data-imagen="<?php echo htmlspecialchars($row['imagen']); ?>"
        data-referencia="<?php echo htmlspecialchars($row['referencia']); ?>">
        Me interesa
    </button>

</div>


</div>

</div>

<?php

}

} else {

echo '<div class="col-12"><p>No se encontraron prendas con los filtros seleccionados.</p></div>';

}

$stmt_prendas->close();
$conn->close();

?>

</div>


<div class="text-center mt-4">
<button id="ver-mas-btn" class="btn" style="display:none; background:black; color:white; border:none;">
Ver más
</button>
</div>

</div>
</div>
</div>
<!-- MODAL COTIZACION -->

<div class="modal fade" id="modalInteres" tabindex="-1">

<div class="modal-dialog modal-lg">

<div class="modal-content">

<div class="modal-header">

<h5 class="modal-title">
Solicitar Cotización
</h5>

<button
type="button"
class="btn-close"
data-bs-dismiss="modal">
</button>

</div>

<div class="modal-body">

<div class="row">

<div class="col-md-5 text-center">

<img
id="modalImagen"
src=""
class="img-fluid rounded border"
style="max-height:300px;">

<h5
id="modalNombre"
class="mt-3">
</h5>

<p id="modalReferencia"></p>

</div>

<div class="col-md-7">

<form
action="enviar_cotizacion.php"
method="POST">

<input
type="hidden"
name="prenda_id"
id="modalPrendaId">

<div class="mb-3">

<label class="form-label">
Número Telefónico
</label>

<input
type="text"
name="telefono"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">
Correo Electrónico
</label>

<input
type="email"
name="correo"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">
Cantidad
</label>

<input
type="number"
name="cantidad"
class="form-control"
value="1"
min="1">

</div>

<div class="text-end">

<button
type="submit"
class="btn btn-success">

Solicitar Cotización

</button>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

</div>
<script>

document.addEventListener('DOMContentLoaded', function(){

const botones =
document.querySelectorAll('.btn-interes');

botones.forEach(function(btn){

btn.addEventListener('click', function(){

document.getElementById('modalPrendaId').value =
this.dataset.id;

document.getElementById('modalNombre').innerHTML =
this.dataset.nombre;

document.getElementById('modalReferencia').innerHTML =
'Referencia: ' + this.dataset.referencia;

document.getElementById('modalImagen').src =
this.dataset.imagen;

});

});

});

</script>
<?php include 'footer.php'; ?>


<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


<script>

$(document).ready(function(){

const cardsPerLoad = 19;

const allCards = $('.prenda-card');

const verMasBtn = $('#ver-mas-btn');

let visibleCards = cardsPerLoad;

allCards.slice(cardsPerLoad).hide();

if (allCards.length > cardsPerLoad) {

verMasBtn.show();

}

verMasBtn.on('click', function() {

allCards.slice(visibleCards, visibleCards + cardsPerLoad).fadeIn();

visibleCards += cardsPerLoad;

if (visibleCards >= allCards.length) {

verMasBtn.hide();

}

});

});

</script>

</body>
</html>