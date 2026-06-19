<?php
require 'conexion.php';

$message = '';
$message_type = '';

// --- Handle Consumo Detallado Form Submission ---
if (isset($_POST['submit_consumo_detallado'])) {
    $prenda_id = $_POST['prenda_id'];
    $talla_id = $_POST['talla_id']; // This is now the actual talla ID
    $tipo_material = $_POST['tipo_material'];
    $material_id = $_POST['material_id'];
    $cantidad = $_POST['cantidad'];

    if (empty($prenda_id) || empty($talla_id) || empty($tipo_material) || empty($material_id) || !is_numeric($cantidad) || $cantidad <= 0) {
        $message = 'Por favor, completa todos los campos y asegúrate de que la cantidad sea un número positivo.';
        $message_type = 'error';
    } else {
        // Check if entry exists, then update, else insert
        $check_sql = "SELECT id FROM consumo_detallado WHERE prenda_id = ? AND talla_id = ? AND tipo_material = ? AND material_id = ?";
        $stmt_check = mysqli_prepare($conn, $check_sql);
        mysqli_stmt_bind_param($stmt_check, "iisi", $prenda_id, $talla_id, $tipo_material, $material_id);
        mysqli_stmt_execute($stmt_check);
        mysqli_stmt_store_result($stmt_check);

        if (mysqli_stmt_num_rows($stmt_check) > 0) {
            // Update existing
            $sql = "UPDATE consumo_detallado SET cantidad = ? WHERE prenda_id = ? AND talla_id = ? AND tipo_material = ? AND material_id = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "diisi", $cantidad, $prenda_id, $talla_id, $tipo_material, $material_id);
        } else {
            // Insert new
            $sql = "INSERT INTO consumo_detallado (prenda_id, talla_id, tipo_material, material_id, cantidad) VALUES (?, ?, ?, ?, ?)";
            // FIX: Corrected bind_param types and number of variables
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "iisiid", $prenda_id, $talla_id, $tipo_material, $material_id, $cantidad);
        }
        mysqli_stmt_close($stmt_check);

        if (mysqli_stmt_execute($stmt)) {
            $message = 'Consumo detallado guardado/actualizado exitosamente.';
            $message_type = 'success';
        } else {
            $message = 'Error al guardar/actualizar el consumo detallado: ' . mysqli_error($conn);
            $message_type = 'error';
        }
        mysqli_stmt_close($stmt);
    }
}

// --- Fetch data for dropdowns ---
$prendas_query = mysqli_query($conn, "SELECT id, nombre FROM prendas ORDER BY nombre");
if (!$prendas_query) { die("Error al cargar prendas: " . mysqli_error($conn)); }

// --- Fetch existing Consumo Detallado data for display ---
$consumo_detallado_display_sql = "
    SELECT
        cd.id,
        p.nombre AS nombre_prenda,
        t.talla AS nombre_talla,
        cd.tipo_material,
        CASE
            WHEN cd.tipo_material = 'insumo' THEN i.nombre
            WHEN cd.tipo_material = 'materia_prima' THEN mp.nombre
            ELSE 'Desconocido'
        END AS nombre_material,
        CASE
            WHEN cd.tipo_material = 'insumo' THEN i.unidad_medida
            WHEN cd.tipo_material = 'materia_prima' THEN mp.unidad_medida
            ELSE ''
        END AS unidad_medida,
        cd.cantidad
    FROM
        consumo_detallado cd
    JOIN
        prendas p ON cd.prenda_id = p.id
    JOIN
        Tallas t ON cd.talla_id = t.id
    LEFT JOIN
        insumos i ON cd.material_id = i.id AND cd.tipo_material = 'insumo'
    LEFT JOIN
        materiasprimas mp ON cd.material_id = mp.id AND cd.tipo_material = 'materia_prima'
    ORDER BY
        p.nombre, t.talla, cd.tipo_material, nombre_material
";
$consumo_detallado_display = mysqli_query($conn, $consumo_detallado_display_sql);
if (!$consumo_detallado_display) { die("Error en la consulta de consumo detallado: " . mysqli_error($conn) . "<br>SQL: " . htmlspecialchars($consumo_detallado_display_sql)); }

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Consumo Detallado</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>Gestión de Consumo Detallado por Prenda y Talla</h1>

        <?php if ($message): ?>
            <div class="message <?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <h2>Añadir/Actualizar Consumo</h2>
        <form action="gestion_consumo.php" method="POST">
            <label for="prenda_id">Prenda:</label>
            <select id="prenda_id" name="prenda_id" required>
                <option value="">Selecciona una prenda</option>
                <?php mysqli_data_seek($prendas_query, 0); // Reset pointer ?>
                <?php while ($row = mysqli_fetch_assoc($prendas_query)): ?>
                    <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['nombre']); ?></option>
                <?php endwhile; ?>
            </select>

            <label for="talla_id">Talla:</label>
            <select id="talla_id" name="talla_id" required>
                <option value="">Selecciona una prenda primero</option>
            </select>

            <!-- Display Talla Parameters -->
            <div id="talla_parameters_display" style="margin-top: 15px; padding: 10px; border: 1px solid #ddd; background-color: #f9f9f9; display: none;">
                <h4>Parámetros de la Talla:</h4>
                <p><strong>Pecho:</strong> <span id="param_pecho"></span></p>
                <p><strong>Largo:</strong> <span id="param_largo"></span></p>
                <p><strong>Manga:</strong> <span id="param_manga"></span></p>
                <p><strong>Espalda:</strong> <span id="param_espalda"></span></p>
            </div>

            <label for="tipo_material">Tipo de Material:</label>
            <select id="tipo_material" name="tipo_material" required>
                <option value="">Selecciona tipo</option>
                <option value="insumo">Insumo</option>
                <option value="materia_prima">Materia Prima</option>
            </select>

            <label for="material_id">Material:</label>
            <select id="material_id" name="material_id" required>
                <option value="">Selecciona tipo de material primero</option>
            </select>

            <label for="cantidad">Cantidad Consumida (por unidad de prenda y talla):</label>
            <input type="number" id="cantidad" name="cantidad" step="0.001" min="0" value="0" required>

            <input type="submit" name="submit_consumo_detallado" value="Guardar Consumo">
        </form>

        <h3>Consumos Detallados Existentes</h3>
        <?php if (mysqli_num_rows($consumo_detallado_display) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Prenda</th>
                        <th>Talla</th>
                        <th>Tipo</th>
                        <th>Material</th>
                        <th>Cantidad</th>
                        <th>Unidad</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($consumo_detallado_display)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['nombre_prenda']); ?></td>
                            <td><?php echo htmlspecialchars($row['nombre_talla']); ?></td>
                            <td><?php echo htmlspecialchars($row['tipo_material']); ?></td>
                            <td><?php echo htmlspecialchars($row['nombre_material']); ?></td>
                            <td><?php echo htmlspecialchars($row['cantidad']); ?></td>
                            <td><?php echo htmlspecialchars($row['unidad_medida']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No hay consumos detallados registrados.</p>
        <?php endif; ?>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const prendaSelect = document.getElementById('prenda_id');
            const tallaSelect = document.getElementById('talla_id');
            const tipoMaterialSelect = document.getElementById('tipo_material');
            const materialSelect = document.getElementById('material_id');
            const cantidadInput = document.getElementById('cantidad');
            const tallaParametersDisplay = document.getElementById('talla_parameters_display');
            const paramPecho = document.getElementById('param_pecho');
            const paramLargo = document.getElementById('param_largo');
            const paramManga = document.getElementById('param_manga');
            const paramEspalda = document.getElementById('param_espalda');

            // Function to load tallas based on selected prenda
            function loadTallas() {
                const prendaId = prendaSelect.value;
                tallaSelect.innerHTML = '<option value="">Cargando tallas...</option>';
                tallaParametersDisplay.style.display = 'none'; // Hide parameters when prenda changes
                if (prendaId) {
                    fetch(`get_tallas_by_prenda.php?prenda_ids[]=${prendaId}`)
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
                                tallaSelect.innerHTML = '<option value="">No hay tallas para esta prenda</option>';
                            }
                            loadConsumptionQuantity(); // Try to load quantity after tallas are loaded
                        })
                        .catch(error => {
                            console.error('Error al cargar tallas:', error);
                            tallaSelect.innerHTML = '<option value="">Error al cargar tallas</option>';
                        });
                } else {
                    tallaSelect.innerHTML = '<option value="">Selecciona una prenda primero</option>';
                    loadConsumptionQuantity(); // Clear quantity if no prenda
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

            // Function to load materials based on type
            function loadMaterials() {
                const tipo = tipoMaterialSelect.value;
                materialSelect.innerHTML = '<option value="">Cargando materiales...</option>';
                if (tipo) {
                    fetch(`get_materials_by_type.php?type=${tipo}`)
                        .then(response => response.json())
                        .then(data => {
                            materialSelect.innerHTML = '<option value="">Selecciona un material</option>';
                            if (data.length > 0) {
                                data.forEach(material => {
                                    const option = document.createElement('option');
                                    option.value = material.id;
                                    option.textContent = `${material.nombre} (${material.unidad_medida})`;
                                    materialSelect.appendChild(option);
                                });
                            } else {
                                materialSelect.innerHTML = '<option value="">No hay materiales de este tipo</option>';
                            }
                            loadConsumptionQuantity(); // Try to load quantity after materials are loaded
                        })
                        .catch(error => {
                            console.error('Error al cargar materiales:', error);
                            materialSelect.innerHTML = '<option value="">Error al cargar materiales</option>';
                        });
                } else {
                    materialSelect.innerHTML = '<option value="">Selecciona tipo de material primero</option>';
                    loadConsumptionQuantity(); // Clear quantity if no type
                }
            }

            // Function to load consumption quantity for selected combination
            function loadConsumptionQuantity() {
                const pId = prendaSelect.value;
                const tId = tallaSelect.value;
                const tmType = tipoMaterialSelect.value;
                const mId = materialSelect.value;

                if (pId && tId && tmType && mId) {
                    // We need talla_name for get_consumption_quantity.php
                    // Get talla_name from the selected option's text content
                    const tallaName = tallaSelect.options[tallaSelect.selectedIndex].textContent;

                    fetch(`get_consumption_quantity.php?prenda_id=${pId}&talla_name=${tallaName}&tipo_material=${tmType}&material_id=${mId}`)
                        .then(response => response.json())
                        .then(data => {
                            cantidadInput.value = data.cantidad !== null ? data.cantidad : 0;
                        })
                        .catch(error => {
                            console.error('Error al cargar cantidad de consumo:', error);
                            cantidadInput.value = 0;
                        });
                } else {
                    cantidadInput.value = 0;
                }
            }

            // Event listeners
            prendaSelect.addEventListener('change', function() {
                loadTallas();
                loadTallaParameters(); // Also load parameters when prenda changes (and talla is selected)
            });
            tallaSelect.addEventListener('change', function() {
                loadTallaParameters();
                loadConsumptionQuantity();
            });
            tipoMaterialSelect.addEventListener('change', loadMaterials);
            materialSelect.addEventListener('change', loadConsumptionQuantity);

            // Initial loads
            if (prendaSelect.value) { loadTallas(); }
            if (tipoMaterialSelect.value) { loadMaterials(); }
            // If all fields are pre-selected (e.g., after form submission with error), load quantity
            if (prendaSelect.value && tallaSelect.value && tipoMaterialSelect.value && materialSelect.value) {
                loadConsumptionQuantity();
            }
        });
    </script>
</body>
</html>
<?php mysqli_close($conn); ?>