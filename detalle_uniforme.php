<?php
include 'conexion.php'; // Incluye el archivo de conexión a la base de datos
include 'header.php'; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detalle de Prenda - Deportiva CIO</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link rel="stylesheet" href="css/detalle.css">
  <style>
@media print {
    body * {
        visibility: hidden;
    }
    #resultados-simulador-container, 
    #resultados-simulador-container * {
        visibility: visible;
    }
    #resultados-simulador-container {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
}

</style>
</head>
<body>

<?php
// --- LÓGICA DE OBTENCIÓN DE DATOS ---
$prenda_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$prenda = null;

if ($prenda_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM prendas WHERE id = ?");
    $stmt->bind_param("i", $prenda_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $prenda = $result->fetch_assoc();
    }
    $stmt->close();
}

if (!$prenda) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Producto no encontrado.</div></div>";
    include 'footer.php';
    exit();
}


?>

<!-- ========= INICIO: SECCIÓN DE DETALLE DEL PRODUCTO ========= -->
<div class="container mt-5">
    <div class="row">

        <!-- Diseños relacionados -->
        <div class="col-md-2">
            <?php if ($result_random): while ($row_random = mysqli_fetch_assoc($result_random)): ?>
                <div class="mb-3">
                    <img src="<?php echo htmlspecialchars($row_random['imagen']); ?>" 
                         alt="Diseño relacionado" 
                         class="img-thumbnail">
                </div>
            <?php endwhile; endif; ?>
        </div>


        <!-- Uniforme con foto del usuario -->
        <div class="col-md-6 text-center">

            <div class="uniforme-container">

                <!-- Cara del usuario -->
                <img id="caraUsuario" class="cara">

                <!-- Imagen del uniforme -->
                <img src="<?php echo htmlspecialchars($prenda['imagen']); ?>" 
                     alt="<?php echo htmlspecialchars($prenda['nombre']); ?>" 
                     class="uniforme img-fluid">

            </div>

        </div>


        <!-- Información del producto -->
        <div class="col-md-4">

            <h1><?php echo htmlspecialchars($prenda['nombre']); ?></h1>

            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active"
                            id="descripcion-tab"
                            data-bs-toggle="tab"
                            data-bs-target="#descripcion"
                            type="button">
                        Descripción
                    </button>
                </li>
            </ul>


            <div class="tab-content p-3 border-top-0">

                <div class="tab-pane fade show active" 
                     id="descripcion">

                    <h5>Descripción del Diseño</h5>

                    <p>
                        <?php echo htmlspecialchars($prenda['descripcion']); ?>
                    </p>

                    <p>
                        <strong>Precio Unitario:</strong> 
                        $<?php echo number_format($prenda['precio']); ?>
                    </p>


                    <?php if (!empty($prenda['tipo'])): ?>
                        <p class="text-danger">
                            <strong>Oferta:</strong>
                            <?php echo htmlspecialchars($prenda['tipo']); ?>
                        </p>
                    <?php endif; ?>


                </div>

            </div>

        </div>


    </div>
</div>

<!-- ========= FIN: SECCIÓN DE DETALLE DEL PRODUCTO ========= -->



<div class="container mt-5">
    <h3 class="mb-3">Simulador de Equipo</h3>
    <div class="card">
        <div class="card-body">
            <p>Define el número de integrantes de tu equipo y genera una plantilla para personalizar sus nombres, números y tallas.</p>
            <div class="row align-items-end g-3">
                <div class="col-md-4">
                    <label for="num-integrantes" class="form-label">Número de Integrantes</label>
                    <input type="number" id="num-integrantes" class="form-control" min="1" max="50" value="10">
                </div>
                <div class="col-md-4">
    <button id="generar-plantilla-btn" 
    class="btn w-100" 
    style="background:black; color:white;">
        Generar Plantilla
    </button>
</div>
            </div>
            <hr>
            <div id="plantilla-container"></div>
            <div id="visualizar-btn-container" class="text-center mt-3" style="display: none;">
                 <button id="visualizar-equipo-btn" 
class="btn" 
style="background:black; color:white; border:none;">
Visualizar Equipo
</button>
            </div>
            <!-- ========= BOTÓN DE IMPRIMIR ========= -->
            <div class="container mt-4 text-center">
                <button class="btn btn-danger" onclick="window.print()">
                    <i class="fas fa-print"></i> Imprimir Resumen
                </button>
            </div>
            <!-- ========= FIN BOTÓN DE IMPRIMIR ========= -->
        </div>
    </div>
</div>
<!-- ========= FIN: SECCIÓN SIMULADOR DE EQUIPO ========= -->

<!-- ========= INICIO: SECCIÓN DE RESULTADOS ========= -->
<div class="container mt-4" id="resultados-simulador-container">
    <h3 class="mb-3" style="display:none;">Resultados de la Simulación</h3>
    <div id="loading-indicator" class="text-center mt-3" style="display: none;">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p>Generando imágenes, por favor espera...</p>
    </div>
    <div id="resultados-simulador" class="row"></div>
</div>
<!-- ========= FIN: SECCIÓN DE RESULTADOS ========= -->

<?php
mysqli_close($conn);
include 'footer.php'; 
?>

<!-- JS de Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- JS para la lógica del simulador -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const generarBtn = document.getElementById('generar-plantilla-btn');
    const visualizarBtn = document.getElementById('visualizar-equipo-btn');
    const numIntegrantesInput = document.getElementById('num-integrantes');
    const plantillaContainer = document.getElementById('plantilla-container');
    const vizBtnContainer = document.getElementById('visualizar-btn-container');
    
    const resultadosContainer = document.getElementById('resultados-simulador');
    const resultadosTitle = document.querySelector('#resultados-simulador-container h3');
    const loadingIndicator = document.getElementById('loading-indicator');

    // Generar la plantilla
    generarBtn.addEventListener('click', function() {
        const numIntegrantes = numIntegrantesInput.value;
        plantillaContainer.innerHTML = '';
        
        if (numIntegrantes > 0 && numIntegrantes <= 30) { // Limitar a 30
            let formHtml = '<form id="plantilla-form"><table class="table table-striped table-hover"><thead><tr><th scope="col">#</th><th scope="col">Alias</th><th scope="col">Número</th><th scope="col">Talla</th></tr></thead><tbody>';
            for (let i = 1; i <= numIntegrantes; i++) {
                formHtml += `
                    <tr>
                        <th scope="row">${i}</th>
                        <td><input type="text" class="form-control form-control-sm" name="alias[]" placeholder="Ej: Ronaldo" required></td>
                        <td><input type="number" class="form-control form-control-sm" name="numero[]" placeholder="Ej: 7" min="0" max="99" required></td>
                        <td>
                            <select class="form-control form-control-sm" name="talla[]" required>
                                <option value="">Seleccione</option>
                                <option value="XS">XS</option>
                                <option value="S">S</option>
                                <option value="M">M</option>
                                <option value="L">L</option>
                                <option value="XL">XL</option>
                                <option value="XXL">XXL</option>
                            </select>
                        </td>
                    </tr>
                `;
            }
            formHtml += '</tbody></table></form>';
            plantillaContainer.innerHTML = formHtml;
            vizBtnContainer.style.display = 'block';
        } else {
            plantillaContainer.innerHTML = '<div class="alert alert-warning">Por favor, introduce un número válido de integrantes (1-30).</div>';
            vizBtnContainer.style.display = 'none';
        }
    });

    // Visualizar el equipo
    visualizarBtn.addEventListener('click', function() {
        const form = document.getElementById('plantilla-form');
        if (!form || !form.checkValidity()) {
            if(form) form.reportValidity();
            return;
        }

        loadingIndicator.style.display = 'block';
        resultadosContainer.innerHTML = '';
        resultadosTitle.style.display = 'none';
        visualizarBtn.disabled = true;

        const formData = new FormData(form);
        const prendaId = <?php echo $prenda_id; ?>;
        formData.append('prenda_id', prendaId);

        fetch('generar_imagenes.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            loadingIndicator.style.display = 'none';
            visualizarBtn.disabled = false;

            if (data.success && data.images.length > 0) {
                resultadosTitle.style.display = 'block';
                data.images.forEach(imgBase64 => {
                    const col = document.createElement('div');
                    col.className = 'col-md-3 col-sm-4 col-6 mb-4';
                    
                    const card = document.createElement('div');
                    card.className = 'card h-100';
                    
                    const img = document.createElement('img');
                    img.src = imgBase64;
                    img.className = 'card-img-top';
                    
                    card.appendChild(img);
                    col.appendChild(card);
                    resultadosContainer.appendChild(col);
                });
            } else {
                resultadosContainer.innerHTML = `<div class="alert alert-danger"><strong>Error:</strong> ${data.error || 'No se pudieron generar las imágenes.'}</div>`;
            }
        })
        .catch(error => {
            loadingIndicator.style.display = 'none';
            visualizarBtn.disabled = false;
            resultadosContainer.innerHTML = `<div class="alert alert-danger">Ocurrió un error de red. Revisa la consola para más detalles.</div>`;
            console.error('Error en fetch:', error);
        });
    });
});
</script>
<script type="module">
import { removeBackground } 
from 'https://cdn.jsdelivr.net/npm/@imgly/background-removal/+esm';

window.removeBackground = removeBackground;
</script>



</body>
</html>