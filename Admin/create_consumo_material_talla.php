<?php
include '../conexion.php';

// --- Fetch prendas para el select ---
$prendas_query = "SELECT id, nombre FROM prendas";
$prendas_result = mysqli_query($conn, $prendas_query);

// --- Fetch materias primas para el select ---
$materias_query = "SELECT id, nombre FROM materiasprimas";
$materias_result = mysqli_query($conn, $materias_query);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_prenda        = $_POST['id_prenda'];
    $id_talla         = $_POST['id_talla'];
    $id_materia_prima = $_POST['id_materia_prima'];
    $cantidad         = $_POST['cantidad'];
    $insumos          = trim($_POST['insumos']); // lo guardamos como string

    $sql = "INSERT INTO consumo_material_talla (id_prenda, id_talla, id_materia_prima, cantidad, insumos) 
            VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Error en la consulta INSERT: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "iiids", $id_prenda, $id_talla, $id_materia_prima, $cantidad, $insumos);

    if (mysqli_stmt_execute($stmt)) {
        $message = "✅ Consumo de material por talla creado exitosamente.";
        $message_type = "success";
    } else {
        $message = "❌ Error al crear consumo de material por talla: " . mysqli_error($conn);
        $message_type = "danger";
    }
    mysqli_stmt_close($stmt);
}
?>

<?php include '../header.php'; ?>

<div class="admin-wrapper">
    <?php include 'sidebar.php'; ?>
    <div class="admin-content">
        <div class="container mt-4">
            <h1>Crear Nuevo Consumo de Material por Talla</h1>

            <?php if (isset($message)): ?>
                <div class="alert alert-<?php echo $message_type; ?>" role="alert">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <form action="create_consumo_material_talla.php" method="post">
                <!-- Prenda -->
                <div class="form-group">
                    <label for="id_prenda">Prenda:</label>
                    <select class="form-control" id="id_prenda" name="id_prenda" required>
                        <option value="">Seleccione una prenda</option>
                        <?php
                        if ($prendas_result && mysqli_num_rows($prendas_result) > 0) {
                            while ($row = mysqli_fetch_assoc($prendas_result)) {
                                echo "<option value=\"" . $row["id"] . "\">" . htmlspecialchars($row["nombre"]) . "</option>";
                            }
                        } else {
                            echo "<option value=\"\">No hay prendas disponibles</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Talla -->
                <div class="form-group">
                    <label for="id_talla">Talla:</label>
                    <select class="form-control" id="id_talla" name="id_talla" required>
                        <option value="">Seleccione una prenda primero</option>
                    </select>
                </div>

                <!-- Parámetros de la talla -->
                <div id="parametros_talla" style="display:none; margin-top:10px;">
                    <h5>Parámetros de la talla</h5>
                    <p><strong>Pecho:</strong> <span id="pecho_val"></span></p>
                    <p><strong>Largo:</strong> <span id="largo_val"></span></p>
                    <p><strong>Manga:</strong> <span id="manga_val"></span></p>
                    <p><strong>Espalda:</strong> <span id="espalda_val"></span></p>
                </div>

                <!-- Materia Prima -->
                <div class="form-group">
                    <label for="id_materia_prima">Materia Prima:</label>
                    <select class="form-control" id="id_materia_prima" name="id_materia_prima" required>
                        <option value="">Seleccione una materia prima</option>
                        <?php
                        if ($materias_result && mysqli_num_rows($materias_result) > 0) {
                            while ($row = mysqli_fetch_assoc($materias_result)) {
                                echo "<option value=\"" . $row["id"] . "\">" . htmlspecialchars($row["nombre"]) . "</option>";
                            }
                        } else {
                            echo "<option value=\"\">No hay materias primas disponibles</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- Cantidad -->
                <div class="form-group">
                    <label for="cantidad">Cantidad:</label>
                    <input type="number" step="0.0001" class="form-control" id="cantidad" name="cantidad" required>
                </div>

               <!-- Campo Insumos -->
<div class="mb-3">
    <label for="insumos" class="form-label">Insumos</label>
    <div class="d-flex">
        <textarea class="form-control" id="insumos" name="insumos" readonly></textarea>
        <button type="button" class="btn btn-secondary ms-2" data-bs-toggle="modal" data-bs-target="#modalInsumos">
            + Agregar
        </button>
    </div>
</div>

<!-- Modal de Insumos -->
<div class="modal fade" id="modalInsumos" tabindex="-1" aria-labelledby="modalInsumosLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalInsumosLabel">Seleccionar Insumos</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <!-- Aquí irán los checkboxes de insumos dinámicos -->
          <div id="listaInsumos" class="col-12"></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="guardarInsumos">Guardar Selección</button>
      </div>
    </div>
  </div>
</div>

<!-- Contenedor donde se mostrarán insumos seleccionados -->
<div id="insumosSeleccionados" class="mt-2"></div>


                <button type="submit" class="btn btn-primary">Crear Consumo</button>
            </form>
            <br>
            <a href="read_consumo_material_talla.php" class="btn btn-secondary">Ver Consumos de Material por Talla</a>
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function () {
    const listaInsumos = document.getElementById("listaInsumos");
    const guardarInsumosBtn = document.getElementById("guardarInsumos");
    const insumosTextarea = document.getElementById("insumos");
    const insumosSeleccionados = document.getElementById("insumosSeleccionados");

    let insumos = [];
    let seleccionados = [];

    // 🔹 Cargar insumos desde PHP
    fetch("get_insumos.php")
        .then(res => res.json())
        .then(data => {
            insumos = data;
            listaInsumos.innerHTML = data.map(i => `
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="${i.nombre}" id="insumo-${i.id}">
                    <label class="form-check-label" for="insumo-${i.id}">
                        ${i.nombre}
                    </label>
                </div>
            `).join("");
        });

    // 🔹 Guardar insumos seleccionados
    guardarInsumosBtn.addEventListener("click", function () {
        const checkboxes = listaInsumos.querySelectorAll("input[type=checkbox]:checked");
        checkboxes.forEach(cb => {
            if (!seleccionados.includes(cb.value)) {
                seleccionados.push(cb.value);
            }
        });
        actualizarInsumos();
        bootstrap.Modal.getInstance(document.getElementById("modalInsumos")).hide();
    });

    // 🔹 Función para actualizar la vista y el textarea
    function actualizarInsumos() {
        // Mostrar en textarea (separado por comas)
        insumosTextarea.value = seleccionados.join(", ");

        // Mostrar lista con botón eliminar
        insumosSeleccionados.innerHTML = seleccionados.map(ins => `
            <span class="badge bg-light text-dark border me-2 mb-2 p-2 d-inline-flex align-items-center">
                ${ins}
                <button type="button" class="btn-close ms-2 eliminarInsumo" data-insumo="${ins}"></button>
            </span>
        `).join("");

        // Manejar eliminación
        document.querySelectorAll(".eliminarInsumo").forEach(btn => {
            btn.addEventListener("click", function () {
                const insumo = this.getAttribute("data-insumo");
                seleccionados = seleccionados.filter(i => i !== insumo);
                actualizarInsumos();
            });
        });
    }
});

</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const id_prenda_select = document.getElementById('id_prenda');
    const talla_select = document.getElementById('id_talla');

    function fetchTallas() {
        const id_prenda = id_prenda_select.value;
        talla_select.innerHTML = '<option value="">Cargando...</option>';

        if (id_prenda) {
            fetch('get_tallas.php?id_prenda=' + id_prenda)
                .then(response => response.json())
                .then(data => {
                    talla_select.innerHTML = '<option value="">Seleccione una talla</option>';
                    if (data.length > 0) {
                        data.forEach(function(talla) {
                            const option = document.createElement('option');
                            option.value = talla.id;
                            option.textContent = talla.talla;
                            option.dataset.pecho = talla.pecho;
                            option.dataset.largo = talla.largo;
                            option.dataset.manga = talla.manga;
                            option.dataset.espalda = talla.espalda;
                            talla_select.appendChild(option);
                        });
                    } else {
                        talla_select.innerHTML = '<option value="">No hay tallas para esta prenda</option>';
                    }
                })
                .catch(error => {
                    console.error('Error fetching tallas:', error);
                    talla_select.innerHTML = '<option value="">Error al cargar tallas</option>';
                });
        } else {
            talla_select.innerHTML = '<option value="">Seleccione una prenda primero</option>';
        }
    }

    function mostrarParametros() {
        const selected = talla_select.options[talla_select.selectedIndex];
        if (selected && selected.dataset.pecho) {
            document.getElementById('parametros_talla').style.display = 'block';
            document.getElementById('pecho_val').textContent = selected.dataset.pecho;
            document.getElementById('largo_val').textContent = selected.dataset.largo;
            document.getElementById('manga_val').textContent = selected.dataset.manga;
            document.getElementById('espalda_val').textContent = selected.dataset.espalda;
        } else {
            document.getElementById('parametros_talla').style.display = 'none';
        }
    }

    id_prenda_select.addEventListener('change', fetchTallas);
    talla_select.addEventListener('change', mostrarParametros);
});
</script>

<?php 
mysqli_close($conn);
include '../footer.php'; 
?>
