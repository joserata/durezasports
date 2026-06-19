<?php
session_start();

include('conexion.php');
include('header.php');

// ❌ ELIMINADO: bloqueo de login (ya no se necesita)

// 🛒 Carrito
$cantidad_carrito = 0;

if (isset($_SESSION['carrito_articulos'])) {
    foreach ($_SESSION['carrito_articulos'] as $item) {
        $cantidad_carrito += $item['cantidad'];
    }
}

$initial_limit = 12;
$articulos = [];

// --- Deportes ---
$deportes_data = [];

$deportes_result = mysqli_query($conn, "SELECT id, deporte FROM deportes ORDER BY deporte ASC");

if ($deportes_result) {
    while ($row = mysqli_fetch_assoc($deportes_result)) {
        $deportes_data[] = $row;
    }
}

$prendas_data = []; // Will be populated via AJAX based on selected deporte

// --- Filtering Logic ---
$search_term = $_GET['search'] ?? '';
$price_min = $_GET['price_min'] ?? '';
$price_max = $_GET['price_max'] ?? '';
$selected_deportes = $_GET['deporte'] ?? [];
$selected_prendas = $_GET['prenda'] ?? [];
$categoria = intval($_GET['categoria'] ?? 0);

$where_clauses = [];
$bind_params = '';
$bind_values = [];

if (!empty($search_term)) {
    $where_clauses[] = "(titulo LIKE ? OR descripcion LIKE ?)";
    $bind_params .= "ss";
    $bind_values[] = "%" . $search_term . "%";
    $bind_values[] = "%" . $search_term . "%";
}

if (is_numeric($price_min) && $price_min !== '') {
    $where_clauses[] = "precio >= ?";
    $bind_params .= "i";
    $bind_values[] = $price_min;
}

if (is_numeric($price_max) && $price_max !== '') {
    $where_clauses[] = "precio <= ?";
    $bind_params .= "i";
    $bind_values[] = $price_max;
}

// Filter by Deportes
if (!empty($selected_deportes)) {
    $deporte_placeholders = implode(',', array_fill(0, count($selected_deportes), '?'));
    $where_clauses[] = "id_deporte IN ($deporte_placeholders)";
    $bind_params .= str_repeat('i', count($selected_deportes));
    $bind_values = array_merge($bind_values, $selected_deportes);
}

// Filter by Prendas
if (!empty($selected_prendas)) {
    $prenda_placeholders = implode(',', array_fill(0, count($selected_prendas), '?'));
    $where_clauses[] = "id_prenda IN ($prenda_placeholders)";
    $bind_params .= str_repeat('i', count($selected_prendas));
    $bind_values = array_merge($bind_values, $selected_prendas);
}
if($categoria > 0){

    $where_clauses[] = "id_categoria = ?";

    $bind_params .= "i";

    $bind_values[] = $categoria;

}
$where_sql = '';
if (!empty($where_clauses)) {
    $where_sql = " WHERE " . implode(" AND ", $where_clauses);
}

$sql = "SELECT id, imagen, titulo, descripcion, precio, codigo_qr, codigo_unico FROM articulos" . $where_sql . " ORDER BY id DESC LIMIT ?";

$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {
    // Add the limit parameter to bind values
    $bind_params .= "i";
    $bind_values[] = $initial_limit;

    // Dynamically bind parameters
    if (!empty($bind_values)) {
        // Create an array of references for bind_param
        $refs = [];
        foreach ($bind_values as $key => $value) {
            $refs[$key] = &$bind_values[$key];
        }
        array_unshift($refs, $bind_params); // Add the types string at the beginning

        call_user_func_array('mysqli_stmt_bind_param', array_merge([$stmt], $refs));
    }
    
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $articulos[] = $row;
        }
    }
    mysqli_stmt_close($stmt);
}

// Get total count for pagination (without limit)
$count_sql = "SELECT COUNT(*) FROM articulos" . $where_sql;
$count_stmt = mysqli_prepare($conn, $count_sql);

if ($count_stmt) {
    // Remove the last 'i' for limit and its value from bind_params and bind_values for the count query
    $count_bind_params = $bind_params;
    $count_bind_values = $bind_values;

    if (substr($count_bind_params, -1) === 'i') { // Check if the last param is for LIMIT
        $count_bind_params = substr($count_bind_params, 0, -1);
        array_pop($count_bind_values); // Remove the limit value
    }

    if (!empty($count_bind_values)) {
        mysqli_stmt_bind_param($count_stmt, $count_bind_params, ...$count_bind_values);
    }
    mysqli_stmt_execute($count_stmt);
    $count_result = mysqli_stmt_get_result($count_stmt);
    $total_articles = mysqli_fetch_row($count_result)[0];
    mysqli_stmt_close($count_stmt);
} else {
    $total_articles = count($articulos); // Fallback
}

?>
<style>
    .articles-container {
        padding: 60px 15px;
        background-color: #fff;
    }
    .page-title {
        color: #C8A189;
        font-weight: bold;
        text-transform: uppercase;
        margin-bottom: 40px;
    }
    .article-card {
        background-color: #fff;
        border: 1px solid #e0e0e0; /* Slightly darker border */
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.08); /* More pronounced default shadow */
        transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease; /* Add border-color to transition */
        height: 100%;
        display: flex;
        flex-direction: column;
        overflow: hidden; /* Ensure rounded corners apply to content */
    }
    .article-card:hover {
        transform: translateY(-8px) scale(1.02); /* More pronounced lift and slight zoom */
        box-shadow: 0 12px 25px rgba(0,0,0,0.2); /* Stronger shadow on hover */
        border-color: #C8A189; /* Highlight border on hover */
    }
    .article-card .card-img-container {
        width: 100%;
        padding-top: 100%; /* 1:1 Aspect Ratio */
        position: relative;
        overflow: hidden;
        border-radius: 8px 8px 0 0;
    }
    .article-card .card-img-top{
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:100%;
    object-fit:contain;
    background:#fff;
    padding:10px;
}
    .article-card:hover .card-img-top {
        transform: scale(1.05); /* Slight zoom on image itself */
        filter: brightness(1) contrast(1); /* Remove slight enhancement on hover */
    }
    .article-card .card-body {
        padding: 15px;
        text-align: center;
    }
    .article-card .card-title{
    min-height:50px;
    font-size:15px;
    font-weight:700;
    line-height:1.3;
    text-align:center;
}
    .article-card .card-price {
        font-size: 1.2rem;
        font-weight: bold;
        color: #C8A189;
    }
    .article-card .card-footer {
        background-color: transparent;
        border-top: 1px solid #eee;
        padding: 10px 15px;
        margin-top: auto; /* Empuja el footer hacia abajo */
    }
    .btn-details {
        background-color: #343a40;
        color: white;
        font-size: 0.8rem;
        width: 100%;
    }
    .btn-details:hover {
        background-color: #23272b;
        color: white;
    }
    #load-more-container {
        padding: 40px 0;
    }
    .article-item {
        display: none; /* Oculto para efecto de aparición */
    }

    /* Custom style for 5 cards per row on large screens */
    @media (min-width: 1200px) { /* Bootstrap's 'lg' breakpoint */
        .col-lg-2.article-item { /* Target the specific column class and article-item */
            flex: 0 0 20%;
            max-width: 20%;
        }
    }
</style>

<div class="container mt-3">

    <div class="d-flex justify-content-between align-items-center">

        <?php if (isset($_SESSION['user_id'])) { ?>

            <div>
                👤 Bienvenido: 
                <strong><?php echo $_SESSION['user_name']; ?></strong>
            </div>

            <a href="logout.php" class="btn btn-danger btn-sm">
                🚪 Cerrar sesión
            </a>

        <?php } else { ?>

            <a href="login.php" class="btn btn-dark btn-sm">
                🔐 Iniciar sesión
            </a>

        <?php } ?>

    </div>

</div>
<div class="container-fluid articles-container">
    <h2 class="text-center page-title">Nuestros Artículos</h2>
    <div class="text-end mb-3">

<a href="carrito_articulos.php"
   class="btn btn-dark">

    🛒 Carrito

    <span id="contador-carrito"
          class="badge bg-danger">

        <?php echo $cantidad_carrito; ?>

    </span>

</a>

</div>
    <div class="row">
            <!-- Sidebar for Filters -->
            <div class="col-md-3">
                <div class="card mb-4">
                    <div class="card-header">Filtros</div>
                    <div class="card-body">
                        <form id="filter-form" method="GET" action="articulos.php">
                            <!-- Search Bar -->
                            <div class="form-group">
                                <label for="search">Buscar</label>
                                <input type="text" class="form-control" id="search" name="search" value="<?php echo htmlspecialchars($search_term); ?>" placeholder="Buscar artÃ­culo...">
                            </div>

                            <!-- Price Range -->
                            <div class="form-group">
                                <label for="price-min-range">Precio Mi­nimo: <span id="price-min-display"><?php echo htmlspecialchars($price_min ?: 0); ?></span></label>
                                <input type="range" class="form-control-range" id="price-min-range" name="price_min" min="0" max="100000" value="<?php echo htmlspecialchars($price_min ?: 0); ?>">
                            </div>
                            <div class="form-group">
                                <label for="price-max-range">Precio Maximo: <span id="price-max-display"><?php echo htmlspecialchars($price_max ?: 100000); ?></span></label>
                                <input type="range" class="form-control-range" id="price-max-range" name="price_max" min="0" max="100000" value="<?php echo htmlspecialchars($price_max ?: 100000); ?>">
                            </div>

                            <!-- Deportes Filter -->
                            <div class="form-group">
                                <label>Deportes</label>
                                <?php foreach ($deportes_data as $deporte): ?>
                                    <div class="form-check">
                                        <input class="form-check-input deporte-checkbox" type="checkbox" name="deporte[]" value="<?php echo $deporte['id']; ?>" id="deporte_<?php echo $deporte['id']; ?>" <?php echo (in_array($deporte['id'], $selected_deportes)) ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="deporte_<?php echo $deporte['id']; ?>">
                                            <?php echo htmlspecialchars($deporte['deporte']); ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <!-- Prendas Filter (Dynamic) -->
                            <div class="form-group" id="prendas-filter-group" style="display: none;">
                                <label>Prendas</label>
                                <div id="prendas-checkboxes">
                                    <!-- Prendas will be loaded here via AJAX -->
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block">Aplicar Filtros</button>
                            <a href="articulos.php" class="btn btn-secondary btn-block mt-2">Limpiar Filtros</a>

                        </form>
                        
                    </div>
                                                <hr>

<h5>Categorías</h5>

<ul class="list-group">

<?php

$resultCategorias = mysqli_query(
    $conn,
    "SELECT id, nom_categoria
     FROM categorias
     ORDER BY nom_categoria ASC"
);

while($cat = mysqli_fetch_assoc($resultCategorias)){
?>

    <li class="list-group-item">

        <a href="articulos.php?categoria=<?php echo $cat['id']; ?>">

            <?php echo htmlspecialchars($cat['nom_categoria']); ?>

        </a>

    </li>

<?php } ?>

</ul>

<a href="articulos.php"
   class="btn btn-dark btn-sm w-100">

    Ver Todos los Artículos

</a>
                </div>
            </div>

            <!-- Articles Grid -->
<!-- Articles Grid -->
<div class="col-lg-9 col-md-8">

    <div class="row" id="articles-grid">

        <?php if (count($articulos) > 0): ?>

            <?php foreach ($articulos as $articulo): ?>

                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 col-12 mb-4 d-flex article-item">

                    <div class="card article-card w-100">

                        <!-- Imagen -->
                        <div class="card-img-container">

                            <a href="articulo_detalle.php?id=<?php echo $articulo['id']; ?>">

                                <img
                                    src="<?php echo htmlspecialchars($articulo['imagen']); ?>"
                                    class="card-img-top"
                                    alt="<?php echo htmlspecialchars($articulo['titulo']); ?>">

                            </a>

                        </div>

                        <!-- Información -->
                        <div class="card-body">

                            <h6 class="card-title">
                                <?php echo htmlspecialchars($articulo['titulo']); ?>
                            </h6>

                            <!-- Código + QR -->
                            <div style="
                                display:flex;
                                justify-content:space-between;
                                align-items:center;
                                margin-bottom:10px;
                            ">

                                <small style="
                                    color:#666;
                                    font-size:11px;
                                    font-weight:600;
                                ">
                                    <?php echo htmlspecialchars($articulo['codigo_unico']); ?>
                                </small>

                                <?php if(!empty($articulo['codigo_qr'])) { ?>

                                    <a href="<?php echo htmlspecialchars($articulo['codigo_qr']); ?>"
                                       target="_blank"
                                       title="Ver código QR">

                                        <img
                                            src="<?php echo htmlspecialchars($articulo['codigo_qr']); ?>"
                                            width="55"
                                            height="55"
                                            alt="QR"
                                            style="
                                                border:1px solid #ddd;
                                                border-radius:4px;
                                                background:#fff;
                                                padding:2px;
                                            ">
                                    </a>

                                <?php } ?>

                            </div>

                            <!-- Precio -->
                            <div class="card-price">

                                $<?php echo number_format($articulo['precio'], 0, ',', '.'); ?>

                            </div>
                            <button
    class="btn btn-success btn-sm w-100 mt-2 agregar-carrito"
    data-id="<?php echo $articulo['id']; ?>"
    data-titulo="<?php echo htmlspecialchars($articulo['titulo']); ?>"
    data-precio="<?php echo $articulo['precio']; ?>"
    data-imagen="<?php echo htmlspecialchars($articulo['imagen']); ?>">

    Agregar al carrito

</button>

                        </div>

                        <!-- Footer -->
                        <div class="card-footer text-center">

                            <a href="articulo_detalle.php?id=<?php echo $articulo['id']; ?>"
                               class="btn btn-dark btn-sm w-100">

                                Ver Más

                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="col-12">

                <div class="alert alert-warning text-center">

                    No hay artículos para mostrar con los filtros seleccionados.

                </div>

            </div>

        <?php endif; ?>

    </div>

    <!-- Botón cargar más -->
    <div id="load-more-container" class="text-center mt-4">

        <?php if (count($articulos) < $total_articles): ?>

            <button
                id="load-more-btn"
                class="btn btn-outline-dark btn-lg"
                data-current-page="1">

                Ver Más Artículos

            </button>

        <?php endif; ?>

    </div>

</div>
        </div>
</div>

<?php include('footer.php'); ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const initialItems = document.querySelectorAll('.article-item');
    initialItems.forEach((item, index) => {
        setTimeout(() => {
            item.style.display = 'flex';
        }, index * 100);
    });

    const loadMoreBtn = document.getElementById('load-more-btn');
    const articlesGrid = document.getElementById('articles-grid');
    
    // Function to get all current filter parameters
    function getFilterParams() {
        const filterForm = document.getElementById('filter-form');
        const formData = new FormData(filterForm);
        const params = new URLSearchParams();
        for (const pair of formData.entries()) {
            params.append(pair[0], pair[1]);
        }
        return params.toString();
    }

    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function() {
            let currentPage = parseInt(this.dataset.currentPage);
            currentPage++;
            this.dataset.currentPage = currentPage;

            loadMoreBtn.textContent = 'Cargando...';
            loadMoreBtn.disabled = true;

            const params = getFilterParams();

            fetch(`cargar_articulos.php?page=${currentPage}&${params}`)
                .then(response => response.text())
                .then(data => {
                    if (data.trim() !== '') {
                        const tempDiv = document.createElement('div');
                        tempDiv.innerHTML = data;
                        
                        Array.from(tempDiv.children).forEach((item, index) => {
                            item.style.display = 'none';
                            articlesGrid.appendChild(item);
                            setTimeout(() => {
                                item.style.display = 'flex';
                            }, index * 100);
                        });

                        loadMoreBtn.textContent = 'Ver MÃ¡s ArtÃ­culos';
                        loadMoreBtn.disabled = false;

                        if (tempDiv.children.length < <?php echo $initial_limit; ?>) {
                             loadMoreBtn.style.display = 'none';
                             loadMoreBtn.textContent = 'No hay mÃ¡s artÃ­culos';
                        }

                    } else {
                        loadMoreBtn.textContent = 'No hay mÃ¡s artÃ­culos';
                        loadMoreBtn.style.display = 'none';
                    }
                })
                .catch(error => {
                    console.error('Error al cargar mÃ¡s artÃ­culos:', error);
                    loadMoreBtn.textContent = 'Error al cargar';
                    loadMoreBtn.disabled = false;
                });
        });
    }

    // Price Range Sliders
    const priceMinRange = document.getElementById('price-min-range');
    const priceMinDisplay = document.getElementById('price-min-display');
    const priceMaxRange = document.getElementById('price-max-range');
    const priceMaxDisplay = document.getElementById('price-max-display');

    if (priceMinRange && priceMinDisplay) {
        priceMinRange.addEventListener('input', function() {
            priceMinDisplay.textContent = this.value;
        });
    }
    if (priceMaxRange && priceMaxDisplay) {
        priceMaxRange.addEventListener('input', function() {
            priceMaxDisplay.textContent = this.value;
        });
    }

    // --- Dynamic Prendas Loading ---
    const deporteCheckboxes = document.querySelectorAll('.deporte-checkbox');
    const prendasFilterGroup = document.getElementById('prendas-filter-group');
    const prendasCheckboxesContainer = document.getElementById('prendas-checkboxes');

    function loadPrendas() {
        const selectedDeportesIds = Array.from(deporteCheckboxes)
                                        .filter(checkbox => checkbox.checked)
                                        .map(checkbox => checkbox.value);

        if (selectedDeportesIds.length > 0) {
            prendasFilterGroup.style.display = 'block';
            fetch(`get_prendas_by_deporte.php?deporte_ids=${selectedDeportesIds.join(',')}`)
                .then(response => response.text())
                .then(data => {
                    prendasCheckboxesContainer.innerHTML = data;

                    // Re-check previously selected prendas after loading
                    const urlParams = new URLSearchParams(window.location.search);
                    const selectedPrendasFromUrl = urlParams.getAll('prenda[]');
                    selectedPrendasFromUrl.forEach(prendaId => {
                        const checkbox = document.querySelector(`#prenda_${prendaId}`);
                        if (checkbox) {
                            checkbox.checked = true;
                        }
                    });
                })
                .catch(error => {
                    console.error('Error al cargar prendas:', error);
                    prendasCheckboxesContainer.innerHTML = '<p class="text-danger">Error al cargar prendas.</p>';
                });
        } else {
            prendasFilterGroup.style.display = 'none';
            prendasCheckboxesContainer.innerHTML = '';
        }
    }

    deporteCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', loadPrendas);
    });

    // Initial load of prendas if any deporte is already checked (e.g., from URL params)
    const anyDeporteChecked = Array.from(deporteCheckboxes).some(checkbox => checkbox.checked);
    if (anyDeporteChecked) {
        loadPrendas();
    }
});
</script>
 <script>

document.addEventListener('click', function(e){

    if(!e.target.classList.contains('agregar-carrito')){
        return;
    }

    let datos = new FormData();

    datos.append('id', e.target.dataset.id);
    datos.append('titulo', e.target.dataset.titulo);
    datos.append('precio', e.target.dataset.precio);
    datos.append('imagen', e.target.dataset.imagen);

    fetch('agregar_carrito.php',{

        method:'POST',
        body:datos

    })
    .then(response => response.json())

    .then(data => {

        console.log(data);

        if(data.ok){

            document.getElementById(
                'contador-carrito'
            ).innerHTML = data.cantidad_total;

            e.target.innerHTML = '✓ Agregado';

            setTimeout(function(){

                e.target.innerHTML =
                'Agregar al carrito';

            },1500);

        }else{

            alert(data.mensaje);

        }

    })

    .catch(error => {

        console.error(error);

        alert('Error al agregar al carrito');

    });

});

</script>