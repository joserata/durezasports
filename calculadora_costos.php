<?php
require 'conexion.php';

// Check if it's an AJAX request for calculation
if (isset($_POST['ajax_request']) && $_POST['ajax_request'] == 'true') {
    header('Content-Type: application/json');

    $selected_prendas = isset($_POST['prendas']) ? $_POST['prendas'] : [];
    $selected_talla_id = isset($_POST['talla']) ? (int)$_POST['talla'] : 0; // This is now the talla ID
    $quantity = isset($_POST['cantidad']) ? (float)$_POST['cantidad'] : 1;

    $results = [
        'materiales' => [],
        'total_costo' => 0,
        'error' => '',
        'disponibilidad_general' => 'ok',
    ];

    if (empty($selected_prendas) || $selected_talla_id === 0 || $quantity <= 0) {
        $results['error'] = 'Por favor, selecciona al menos una prenda, una talla y una cantidad válida.';
        echo json_encode($results);
        exit();
    }

    $aggregated_materials = [];
    $total_costo = 0;
    $all_materials_available = true;

    // Aggregate consumption from consumo_detallado for all selected prenda-talla combinations
    foreach ($selected_prendas as $prenda_id) {
        $sql_consumo_detallado = "
            SELECT
                cd.tipo_material,
                cd.material_id,
                cd.cantidad AS cantidad_por_unidad,
                CASE
                    WHEN cd.tipo_material = 'insumo' THEN i.nombre
                    WHEN cd.tipo_material = 'materia_prima' THEN mp.nombre
                END AS nombre_material,
                CASE
                    WHEN cd.tipo_material = 'insumo' THEN i.unidad_medida
                    WHEN cd.tipo_material = 'materia_prima' THEN mp.unidad_medida
                END AS unidad_medida,
                CASE
                    WHEN cd.tipo_material = 'insumo' THEN i.cantidad_actual
                    WHEN cd.tipo_material = 'materia_prima' THEN mp.cantidad_actual
                END AS cantidad_actual
            FROM
                consumo_detallado cd
            LEFT JOIN
                insumos i ON cd.material_id = i.id AND cd.tipo_material = 'insumo'
            LEFT JOIN
                materiasprimas mp ON cd.material_id = mp.id AND cd.tipo_material = 'materia_prima'
            WHERE
                cd.prenda_id = ? AND cd.talla_id = ?
        ";
        $stmt_consumo = mysqli_prepare($conn, $sql_consumo_detallado);
        mysqli_stmt_bind_param($stmt_consumo, "ii", $prenda_id, $selected_talla_id);
        mysqli_stmt_execute($stmt_consumo);
        $res_consumo = mysqli_stmt_get_result($stmt_consumo);

        if ($res_consumo) {
            while ($row_consumo = mysqli_fetch_assoc($res_consumo)) {
                $material_name = $row_consumo['nombre_material'];
                $material_unidad = $row_consumo['unidad_medida'];
                $material_cantidad_needed = (float)$row_consumo['cantidad_por_unidad'] * $quantity;
                $material_cantidad_actual = (float)$row_consumo['cantidad_actual'];

                // Placeholder cost logic (you need to add cost_unitario to your tables)
                $costo_unitario = 0; 
                if ($row_consumo['tipo_material'] == 'insumo') {
                    $costo_unitario = 0.50; // Example cost for insumos
                } elseif ($row_consumo['tipo_material'] == 'materia_prima') {
                    $costo_unitario = 5.00; // Example cost for materiasprimas
                }

                $disponible = ($material_cantidad_actual >= $material_cantidad_needed);
                if (!$disponible) $all_materials_available = false;

                if (!isset($aggregated_materials[$material_name])) {
                    $aggregated_materials[$material_name] = [
                        'nombre' => $material_name,
                        'unidad' => $material_unidad,
                        'costo_unitario' => $costo_unitario,
                        'cantidad_total' => 0,
                        'disponible' => true, // Will be updated if any part is unavailable
                        'cantidad_actual' => $material_cantidad_actual,
                        'costo_total_material' => 0,
                    ];
                }
                $aggregated_materials[$material_name]['cantidad_total'] += $material_cantidad_needed;
                $aggregated_materials[$material_name]['disponible'] = $aggregated_materials[$material_name]['disponible'] && $disponible;
                $aggregated_materials[$material_name]['costo_total_material'] = $aggregated_materials[$material_name]['cantidad_total'] * $costo_unitario;
                $total_costo += $material_cantidad_needed * $costo_unitario;
            }
        }
        mysqli_stmt_close($stmt_consumo);
    }

    $results['materiales'] = array_values($aggregated_materials);
    $results['total_costo'] = $total_costo;
    $results['disponibilidad_general'] = $all_materials_available ? 'ok' : 'insuficiente';

    echo json_encode($results);
    mysqli_close($conn);
    exit();
}

// Check if it's an AJAX request for saving calculation
if (isset($_POST['save_calculation_request']) && $_POST['save_calculation_request'] == 'true') {
    header('Content-Type: application/json');

    $prenda_id = isset($_POST['prenda_id']) ? (int)$_POST['prenda_id'] : 0;
    $talla_id = isset($_POST['talla_id']) ? (int)$_POST['talla_id'] : 0; // This is now the talla ID
    $cantidad_uniformes = isset($_POST['cantidad_uniformes']) ? (int)$_POST['cantidad_uniformes'] : 0;
    $total_costo_estimado = isset($_POST['total_costo_estimado']) ? (float)$_POST['total_costo_estimado'] : 0;
    $resumen_materiales_json = isset($_POST['resumen_materiales_json']) ? $_POST['resumen_materiales_json'] : '';

    $response = ['success' => false, 'message' => ''];

    if ($prenda_id === 0 || $talla_id === 0 || $cantidad_uniformes === 0 || $total_costo_estimado === 0 || empty($resumen_materiales_json)) {
        $response['message'] = 'Datos incompletos para guardar el cálculo.';
        echo json_encode($response);
        exit();
    }

    $sql = "INSERT INTO consumoporprenda (prenda_id, talla_id, cantidad_uniformes, total_costo_estimado, resumen_materiales_json) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iiids", $prenda_id, $talla_id, $cantidad_uniformes, $total_costo_estimado, $resumen_materiales_json);

    if (mysqli_stmt_execute($stmt)) {
        $response['success'] = true;
        $response['message'] = 'Cálculo guardado exitosamente.';
    } else {
        $response['message'] = 'Error al guardar el cálculo: ' . mysqli_error($conn);
    }
    mysqli_stmt_close($stmt);

    echo json_encode($response);
    mysqli_close($conn);
    exit();
}

// --- HTML and initial page load logic ---

// Fetch data for dropdowns and checkboxes
$prendas_query = mysqli_query($conn, "SELECT id, nombre FROM prendas ORDER BY nombre");
if (!$prendas_query) { die("Error al cargar prendas: " . mysqli_error($conn)); }

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de Consumo de Materiales</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .disponible-ok { color: green; font-weight: bold; }
        .disponible-no { color: red; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Calculadora de Consumo de Materiales</h1>

        <form id="calculatorForm">
            <h2>Selecciona Opciones</h2>
            <div class="form-group">
                <label>Prendas:</label><br>
                <?php while ($row = mysqli_fetch_assoc($prendas_query)): ?>
                    <input type="checkbox" id="prenda_<?php echo $row['id']; ?>" name="prendas[]" value="<?php echo $row['id']; ?>">
                    <label for="prenda_<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['nombre']); ?></label><br>
                <?php endwhile; ?>
            </div>

            <div class="form-group">
                <label for="talla">Talla:</label>
                <select id="talla" name="talla" required>
                    <option value="">Selecciona una prenda primero</option>
                </select>
            </div>

            <!-- Display Talla Parameters -->
            <div id="talla_parameters_display" style="margin-top: 15px; padding: 10px; border: 1px solid #ddd; background-color: #f9f9f9; display: none;">
                <h4>Parámetros de la Talla:</h4>
                <p><strong>Pecho:</strong> <span id="param_pecho"></span></p>
                <p><strong>Largo:</strong> <span id="param_largo"></span></p>
                <p><strong>Manga:</strong> <span id="param_manga"></span></p>
                <p><strong>Espalda:</strong> <span id="param_espalda"></span></p>
            </div>

            <div class="form-group">
                <label for="cantidad">Cantidad de Uniformes:</label>
                <input type="number" id="cantidad" name="cantidad" value="1" min="1" required>
            </div>
            <button type="button" id="saveCalculationBtn" style="display:none;">Guardar Cálculo</button>
        </form>

        <h2>Resultados del Cálculo</h2>
        <div id="results" class="results-section">
            <p>Selecciona las opciones para ver el cálculo.</p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('calculatorForm');
            const prendaCheckboxes = form.querySelectorAll('input[name="prendas[]"]');
            const tallaSelect = document.getElementById('talla');
            const quantityInput = document.getElementById('cantidad');
            const resultsDiv = document.getElementById('results');
            const saveCalculationBtn = document.getElementById('saveCalculationBtn');

            const tallaParametersDisplay = document.getElementById('talla_parameters_display');
            const paramPecho = document.getElementById('param_pecho');
            const paramLargo = document.getElementById('param_largo');
            const paramManga = document.getElementById('param_manga');
            const paramEspalda = document.getElementById('param_espalda');

            let lastCalculationData = null; // To store the last successful calculation for saving

            // Function to load tallas based on selected prenda(s)
            function loadTallas() {
                const selectedPrendaIds = Array.from(prendaCheckboxes)
                                            .filter(checkbox => checkbox.checked)
                                            .map(checkbox => checkbox.value);

                tallaSelect.innerHTML = '<option value="">Cargando tallas...</option>';
                tallaParametersDisplay.style.display = 'none'; // Hide parameters when prenda changes

                if (selectedPrendaIds.length > 0) {
                    const params = new URLSearchParams();
                    selectedPrendaIds.forEach(id => params.append('prenda_ids[]', id));

                    fetch(`get_tallas_by_prenda.php?${params.toString()}`)
                        .then(response => response.json())
                        .then(data => {
                            tallaSelect.innerHTML = '<option value="">Selecciona una talla</option>';
                            if (data.length > 0) {
                                data.forEach(talla => {
                                    const option = document.createElement('option');
                                    option.value = talla.id; // Use talla.id as value
                                    option.textContent = talla.talla;
                                    tallaSelect.appendChild(option);
                                });
                            } else {
                                tallaSelect.innerHTML = '<option value="">No hay tallas para las prendas seleccionadas</option>';
                            }
                            fetchData(); // Trigger calculation after tallas are loaded
                        })
                        .catch(error => {
                            console.error('Error al cargar tallas:', error);
                            tallaSelect.innerHTML = '<option value="">Error al cargar tallas</option>';
                        });
                } else {
                    tallaSelect.innerHTML = '<option value="">Selecciona una prenda primero</option>';
                    fetchData(); // Trigger calculation even if no prenda is selected (will show error)
                }
            }

            // Function to load material parameters
            function loadTallaParameters() {
                const tallaId = tallaSelect.value;
                if (tallaId) {
                    fetch(`get_talla_parameters.php?talla_id=${tallaId}`)
                        .then(response => response.json())
                        .then(data => {
                            if (data) {
                                paramPecho.textContent = data.pecho !== null ? data.pecho : 'N/A';
                                paramLargo.textContent = data.largo !== null ? data.largo : 'N/A';
                                paramManga.textContent = data.manga !== null ? data.manga : 'N/A';
                                paramEspalda.textContent = data.espalda !== null ? data.espalda : 'N/A';
                                tallaParametersDisplay.style.display = 'block';
                            } else {
                                tallaParametersDisplay.style.display = 'none';
                            }
                        })
                        .catch(error => {
                            console.error('Error al cargar parámetros de talla:', error);
                            tallaParametersDisplay.style.display = 'none';
                        });
                } else {
                    tallaParametersDisplay.style.display = 'none';
                }
            }

            function fetchData() {
                const formData = new FormData(form);
                formData.append('ajax_request', 'true');

                fetch('calculadora_costos.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        resultsDiv.innerHTML = `<p class="message error">${data.error}</p>`;
                        saveCalculationBtn.style.display = 'none';
                        lastCalculationData = null;
                    } else {
                        let html = '';
                        if (data.materiales.length > 0) {
                            html += '<table>';
                            html += '<thead><tr><th>Material</th><th>Cantidad Necesaria</th><th>Unidad</th><th>Disponible</th><th>Costo Unitario</th><th>Costo Total</th></tr></thead>';
                            html += '<tbody>';
                            data.materiales.forEach(material => {
                                const disponibilidadClass = material.disponible ? 'disponible-ok' : 'disponible-no';
                                const disponibilidadText = material.disponible ? 'Sí' : `No (${material.cantidad_actual} ${material.unidad})`;
                                html += `<tr>
                                    <td>${material.nombre}</td>
                                    <td>${material.cantidad_total.toFixed(4)}</td>
                                    <td>${material.unidad}</td>
                                    <td class="${disponibilidadClass}">${disponibilidadText}</td>
                                    <td>$${material.costo_unitario.toFixed(2)}</td>
                                    <td>$${material.costo_total_material.toFixed(2)}</td>
                                </tr>`;
                            });
                            html += '</tbody>';
                            html += '</table>';
                            html += `<p><strong>Costo Total Estimado: $${data.total_costo.toFixed(2)}</strong></p>`;
                            
                            const disponibilidadGeneralClass = data.disponibilidad_general === 'ok' ? 'disponible-ok' : 'disponible-no';
                            const disponibilidadGeneralText = data.disponibilidad_general === 'ok' ? 'Todos los materiales están disponibles.' : '¡Atención! Algunos materiales son insuficientes.';
                            html += `<p class="${disponibilidadGeneralClass}">${disponibilidadGeneralText}</p>`;

                            saveCalculationBtn.style.display = 'block'; // Show save button
                            lastCalculationData = data; // Store data for saving

                        } else {
                            html += '<p>No se encontraron materiales para las opciones seleccionadas.</p>';
                            saveCalculationBtn.style.display = 'none';
                            lastCalculationData = null;
                        }
                        resultsDiv.innerHTML = html;
                    }
                })
                .catch(error => {
                    console.error('Error fetching data:', error);
                    resultsDiv.innerHTML = '<p class="message error">Ocurrió un error al procesar la solicitud.</p>';
                    saveCalculationBtn.style.display = 'none';
                    lastCalculationData = null;
                });
            }

            // Save Calculation Function
            saveCalculationBtn.addEventListener('click', function() {
                if (!lastCalculationData) {
                    alert('No hay un cálculo válido para guardar.');
                    return;
                }

                const prendaIds = Array.from(prendaCheckboxes)
                                    .filter(checkbox => checkbox.checked)
                                    .map(checkbox => checkbox.value);
                const tallaId = tallaSelect.value; // This is now talla.id
                const cantidadUniformes = quantityInput.value;

                if (prendaIds.length === 0 || !tallaId || !cantidadUniformes) {
                    alert('Por favor, selecciona todos los campos antes de guardar.');
                    return;
                }

                // For simplicity, we'll save the first selected prenda_id. 
                // If multiple prendas are selected, you might want to save multiple entries or aggregate differently.
                const prendaIdToSave = prendaIds[0]; 

                const saveFormData = new FormData();
                saveFormData.append('save_calculation_request', 'true');
                saveFormData.append('prenda_id', prendaIdToSave);
                saveFormData.append('talla_id', tallaId); // Pass talla.id
                saveFormData.append('cantidad_uniformes', cantidadUniformes);
                saveFormData.append('total_costo_estimado', lastCalculationData.total_costo);
                saveFormData.append('resumen_materiales_json', JSON.stringify(lastCalculationData.materiales));

                fetch('calculadora_costos.php', {
                    method: 'POST',
                    body: saveFormData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                    } else {
                        alert('Error al guardar: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error al guardar el cálculo:', error);
                    alert('Ocurrió un error al guardar el cálculo.');
                });
            });

            // Event listeners
            prendaCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', loadTallas);
            });
            tallaSelect.addEventListener('change', function() {
                loadTallaParameters();
                fetchData(); // Also fetch data when talla changes
            });
            quantityInput.addEventListener('input', fetchData);

            // Initial load
            loadTallas();
        });
    </script>
</body>
</html>
<?php mysqli_close($conn); ?>
