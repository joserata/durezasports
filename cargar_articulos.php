<?php
include('conexion.php');

// Define cuántos artículos cargar por página/click
$limit = 12; // Now consistent with initial load for subsequent pages

// Obtiene el número de página desde la solicitud AJAX
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;

// --- Filtering Logic ---
$search_term = $_GET['search'] ?? '';
$price_min = $_GET['price_min'] ?? '';
$price_max = $_GET['price_max'] ?? '';
$selected_deportes = $_GET['deporte'] ?? [];
$selected_prendas = $_GET['prenda'] ?? [];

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

$where_sql = '';
if (!empty($where_clauses)) {
    $where_sql = " WHERE " . implode(" AND ", $where_clauses);
}

// Calculate the offset
$offset = ($page - 1) * $limit;

$sql = "SELECT id, imagen, titulo, descripcion, precio FROM articulos" . $where_sql . " ORDER BY id DESC LIMIT ? OFFSET ?";
$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {
    // Add the limit and offset parameters to bind values
    $bind_params .= "ii";
    $bind_values[] = $limit;
    $bind_values[] = $offset;

    // Dynamically bind parameters
    if (!empty($bind_values)) {
        mysqli_stmt_bind_param($stmt, $bind_params, ...$bind_values);
    }
    
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $html = '';
    if ($result && mysqli_num_rows($result) > 0) {
        while ($articulo = mysqli_fetch_assoc($result)) {
            // The card structure here must be identical to articulos.php
            $html .= '
            <div class="col-lg-4 col-md-6 col-sm-6 mb-4 d-flex align-items-stretch article-item">
                <div class="card article-card">
                    <div class="card-img-container">
                        <img src="' . htmlspecialchars($articulo['imagen']) . '" class="card-img-top" alt="' . htmlspecialchars($articulo['titulo']) . '">
                    </div>
                    <div class="card-body">
                        <h6 class="card-title">' . htmlspecialchars($articulo['titulo']) . '</h6>
                        <div class="card-price">$' . number_format($articulo['precio'], 2) . '</div>
                    </div>
                    <div class="card-footer text-center">
                        <a href="articulo_detalle.php?id=' . $articulo['id'] . '" class="btn btn-sm btn-details">Ver MÃ¡s</a>
                    </div>
                </div>
            </div>';
        }
    }
    echo $html;
} else {
    // Handle prepared statement error
    error_log("Error preparing statement in cargar_articulos.php: " . mysqli_error($conn));
    echo '';
}

mysqli_close($conn);
?>
