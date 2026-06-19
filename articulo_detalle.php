<?php
include('header.php');
include('conexion.php'); // Conexión a la DB

// --- Fetch Deportes and Prendas for Filters ---
$deportes_data = [];
$deportes_result = mysqli_query($conn, "SELECT id, deporte FROM deportes ORDER BY deporte ASC");
if ($deportes_result) {
    while ($row = mysqli_fetch_assoc($deportes_result)) {
        $deportes_data[] = $row;
    }
}

// Validar que el ID es un número
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: articulos.php");
    exit();
}

$articulo_id = intval($_GET['id']);
$articulo = null;

$sql = "SELECT imagen, titulo, descripcion, precio FROM articulos WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $articulo_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($result && mysqli_num_rows($result) > 0) {
        $articulo = mysqli_fetch_assoc($result);
    }
}

?>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
    .article-detail-container {
        padding: 60px 15px;
        background-color: #fff;
    }
    .article-img {
        width: 100%;
        border-radius: 10px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    .article-title {
        color: #C8A189;
        font-weight: bold;
        text-transform: uppercase;
    }
    .article-price {
        font-size: 2.5rem;
        font-weight: bold;
        color: #343a40;
        margin-bottom: 20px;
    }
    .article-description {
        line-height: 1.8;
        font-size: 1.1rem;
        color: #555;
    }
    .btn-back {
        border-color: #C8A189;
        color: #C8A189;
        font-weight: bold;
    }
    .btn-back:hover {
        background-color: #C8A189;
        color: white;
    }

    /* Styles for the sidebar */
    .card-header {
        background-color: #f8f9fa;
        padding: 0.75rem 1.25rem;
        margin-bottom: 0;
        border-bottom: 1px solid rgba(0,0,0,.125);
        border-radius: calc(0.25rem - 1px) calc(0.25rem - 1px) 0 0;
        font-weight: bold;
    }
    .form-group {
        margin-bottom: 1rem;
    }
    .form-check {
        margin-bottom: 0.5rem;
    }
    .btn-block {
        display: block;
        width: 100%;
    }
    .mt-2 {
        margin-top: 0.5rem !important;
    }
</style>

<div class="container-fluid article-detail-container">
    <div class="row">
        <!-- Sidebar for Filters (col-md-3) -->
        <div class="col-md-3">
            <div class="card mb-4">
                <div class="card-header">Filtros</div>
                <div class="card-body">
                    <form id="filter-form" method="GET" action="articulos.php">
                        <!-- Search Bar -->
                        <div class="form-group">
                            <label for="search">Buscar</label>
                            <input type="text" class="form-control" id="search" name="search" value="" placeholder="Buscar artÃ­culo...">
                        </div>

                        <!-- Price Range -->
                        <div class="form-group">
                            <label for="price-min-range">Precio Mi­nimo: <span id="price-min-display">0</span></label>
                            <input type="range" class="form-control-range" id="price-min-range" name="price_min" min="0" max="100000" value="0">
                        </div>
                        <div class="form-group">
                            <label for="price-max-range">Precio Maximo: <span id="price-max-display">100000</span></label>
                            <input type="range" class="form-control-range" id="price-max-range" name="price_max" min="0" max="100000" value="100000">
                        </div>

                        <!-- Deportes Filter -->
                        <div class="form-group">
                            <label>Deportes</label>
                            <?php foreach ($deportes_data as $deporte): ?>
                                <div class="form-check">
                                    <input class="form-check-input deporte-checkbox" type="checkbox" name="deporte[]" value="<?php echo $deporte['id']; ?>" id="deporte_<?php echo $deporte['id']; ?>">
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
            </div>
        </div>

        <!-- Main Article Content (col-md-9) -->
        <div class="col-md-9">
            <?php if ($articulo): ?>
                <div class="row">
                    <!-- Columna de la imagen -->
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <img src="<?php echo htmlspecialchars($articulo['imagen']); ?>" alt="<?php echo htmlspecialchars($articulo['titulo']); ?>" class="img-fluid article-img">
                    </div>
                    <!-- Columna del contenido -->
                    <div class="col-lg-6 d-flex flex-column">
                        <h1 class="article-title"><?php echo htmlspecialchars($articulo['titulo']); ?></h1>
                        <div class="article-price my-3">$<?php echo number_format($articulo['precio'], 2); ?></div>
                        <div class="article-description">
                            <p><?php echo nl2br(htmlspecialchars($articulo['descripcion'])); ?></p>
                        </div>
                        <div class="mt-auto">
                            <a href="articulos.php" class="btn btn-back">← Volver a Artículos</a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="text-center">
                    <h2>Artículo no encontrado</h2>
                    <p>El artículo que buscas no existe o ha sido eliminado.</p>
                    <a href="articulos.php" class="btn btn-primary">Volver a Artículos</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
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

<?php include('footer.php'); ?>