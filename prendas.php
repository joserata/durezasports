<?php
// Archivo de conexión a la base de datos
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'gestion_prendas';

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Obtener la prenda y la talla seleccionada por defecto si están disponibles
$prenda_id = isset($_GET['prenda']) ? $_GET['prenda'] : null;
$talla_id = isset($_GET['talla']) ? $_GET['talla'] : null;

// Si hay un prenda seleccionada, cargar las tallas predeterminadas para esa prenda
if ($prenda_id) {
    $resultado_tallas = mysqli_query($conn, "SELECT id, talla FROM Tallas WHERE prenda_id = '$prenda_id'");
    // Rellenar las tallas en el select de tallas
    $tallas = [];
    while ($fila = mysqli_fetch_assoc($resultado_tallas)) {
        $tallas[] = $fila;
    }
}

// Si hay una talla seleccionada, obtener las medidas para esa talla
$medidas = [];
if ($talla_id) {
    $resultado_medidas = mysqli_query($conn, "SELECT pecho, largo, manga, espalda FROM Tallas WHERE id = '$talla_id'");
    $medidas = mysqli_fetch_assoc($resultado_medidas);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Tallas y Medidas</title>
    <link rel="stylesheet" href="styles.css">
    <script src="script.js" defer></script>
</head>
<body>
    
    <div class="container">
        <h1>Gestión de Tallas y Medidas</h1>
        <form id="form-tallas" method="POST" action="guardar_talla.php">
    <label for="prenda">Tipo de Prenda:</label>
    <select id="prenda" name="prenda" onchange="cargarTallasPorPrenda()">
        <option value="">Seleccione una prenda</option>
        <?php
        $resultado = mysqli_query($conn, "SELECT id, nombre, imagen FROM Prendas");
        while ($fila = mysqli_fetch_assoc($resultado)) {
            echo "<option value='" . $fila['id'] . "' data-imagen='" . $fila['imagen'] . "'>" . $fila['nombre'] . "</option>";
        }
        ?>
    </select>
    
    <!-- Contenedor para la imagen -->
    <div id="imagen-prenda" style="display: inline-block; margin-left: 20px;">
        <img id="imagen-prenda-img" src="" alt="Imagen de la prenda" style="max-width: 200px; display: none;">
    </div>
</form>

            
            <label for="talla">Talla:</label>
            <select id="talla" name="talla" onchange="cargarMedidasPorTalla()">
                <option value="">Seleccione una talla</option>
                <?php foreach ($tallas as $talla) { ?>
                    <option value="<?php echo $talla['id']; ?>" <?php echo ($talla['id'] == $talla_id) ? 'selected' : ''; ?>>
                        <?php echo $talla['talla']; ?>
                    </option>
                <?php } ?>
            </select>
            
            <h3>Medidas por Talla</h3>
<div class="medidas">
    <label for="pecho">Pecho (cm):</label>
    <input type="number" id="pecho" name="pecho" min="0" value="<?php echo isset($medidas['pecho']) ? $medidas['pecho'] : '0'; ?>" oninput="calcularSumaTalla()">
    
    <label for="largo">Largo (cm):</label>
    <input type="number" id="largo" name="largo" min="0" value="<?php echo isset($medidas['largo']) ? $medidas['largo'] : '0'; ?>" oninput="calcularSumaTalla()">
    
    <label for="manga">Manga (cm):</label>
    <input type="number" id="manga" name="manga" min="0" value="<?php echo isset($medidas['manga']) ? $medidas['manga'] : '0'; ?>" oninput="calcularSumaTalla()">
    
    <label for="espalda">Espalda (cm):</label>
    <input type="number" id="espalda" name="espalda" min="0" value="<?php echo isset($medidas['espalda']) ? $medidas['espalda'] : '0'; ?>" oninput="calcularSumaTalla()">
</div>

<!-- Campo para mostrar la suma total -->
<p><strong>Suma Total de Medidas (cm):</strong> <span id="totalTalla">0</span></p>

<!-- Campo para ingresar el número con el que se multiplicará la suma total -->
<label for="multiplicador">Multiplicador:</label>
<input type="number" id="multiplicador" name="multiplicador" min="0" value="1" oninput="calcularMultiplicacion()">

<!-- Campo para mostrar el resultado de la multiplicación -->
<p><strong>Resultado de la Multiplicación:</strong> <span id="resultadoMultiplicacion">0</span></p>


<!-- Campo para mostrar la suma total -->
<p><strong>Suma Total de Medidas (cm):</strong> <span id="totalTalla">0</span></p>

<!-- Campo para ingresar el número con el que se multiplicará la suma total -->
<label for="multiplicador">Multiplicador:</label>
<input type="number" id="multiplicador" name="multiplicador" min="0" value="1" oninput="calcularMultiplicacion()">

<!-- Campo para mostrar el resultado de la multiplicación -->
<p><strong>Resultado de la Multiplicación:</strong> <span id="resultadoMultiplicacion">0</span></p>


<!-- Campo para mostrar la suma total -->
<p><strong>Suma Total de Medidas (cm):</strong> <span id="totalTalla">0</span></p>

            
            <h3>Consumo de Material</h3>
            <h3>Materias Primas e Insumos</h3>
            <h3>Materias Primas</h3>
<label for="materiasprimas">Materias Primas:</label>
<select id="materiasprimas" name="materiasprimas" onchange="mostrarCantidadDisponible('materiasprimas')">
    <option value="">Seleccione una materia prima</option>
    <?php
    $resultado = mysqli_query($conn, "SELECT id, nombre, unidad_medida, cantidad_actual FROM materiasprimas");
    while ($fila = mysqli_fetch_assoc($resultado)) {
        echo "<option value='" . $fila['id'] . "' data-cantidad='" . $fila['cantidad_actual'] . "'>" 
             . $fila['nombre'] . " - " . $fila['unidad_medida'] . "</option>";
    }
    ?>
</select>
<p><strong>Cantidad Disponible:</strong> <span id="cantidadMateriasPrimas">-</span></p>
<label for="cantidad_materiasprimas">Cantidad a Utilizar:</label>
<input type="number" id="cantidad_materiasprimas" name="cantidad_materiasprimas" min="0">

<h3>Insumos</h3>
<label for="insumos">Insumos:</label>
<select id="insumos" name="insumos" onchange="mostrarCantidadDisponible('insumos')">
    <option value="">Seleccione un insumo</option>
    <?php
    $resultado = mysqli_query($conn, "SELECT id, nombre, unidad_medida, cantidad_actual FROM insumos");
    while ($fila = mysqli_fetch_assoc($resultado)) {
        echo "<option value='" . $fila['id'] . "' data-cantidad='" . $fila['cantidad_actual'] . "'>" 
             . $fila['nombre'] . " - " . $fila['unidad_medida'] . "</option>";
    }
    ?>
</select>

<p><strong>Cantidad Disponible:</strong> <span id="cantidadInsumos">-</span></p>
<label for="cantidad_insumos">Cantidad a Utilizar:</label>
<input type="number" id="cantidad_insumos" name="cantidad_insumos" min="0">



            </div>
            
            <button type="submit">Guardar Talla y Consumo</button>
        </form>
        
        <h2>Listado de Tallas y Consumos</h2>
        <table>
            <thead>
                <tr>
                    <th>Prenda</th>
                    <th>Talla</th>
                    <th>Pecho (cm)</th>
                    <th>Largo (cm)</th>
                    <th>Manga (cm)</th>
                    <th>Espalda (cm)</th>
                    <th>Tela</th>
                    <th>Insumos</th>
                </tr>
            </thead>
            <tbody id="lista-tallas">
                <?php
                $resultado = mysqli_query($conn, "SELECT P.nombre AS prenda, T.talla, T.pecho, T.largo, T.manga, T.espalda, I1.nombre AS tela, GROUP_CONCAT(I2.nombre SEPARATOR ', ') AS insumos FROM Tallas T JOIN Prendas P ON T.prenda_id = P.id JOIN Insumos I1 ON T.tela = I1.id LEFT JOIN Talla_Insumos TI ON T.id = TI.talla_id LEFT JOIN Insumos I2 ON TI.insumo_id = I2.id GROUP BY T.id");
                while ($fila = mysqli_fetch_assoc($resultado)) {
                    echo "<tr>
                            <td>" . $fila['prenda'] . "</td>
                            <td>" . $fila['talla'] . "</td>
                            <td>" . $fila['pecho'] . "</td>
                            <td>" . $fila['largo'] . "</td>
                            <td>" . $fila['manga'] . "</td>
                            <td>" . $fila['espalda'] . "</td>
                            <td>" . $fila['tela'] . "</td>
                            <td>" . $fila['insumos'] . "</td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    <script>
   
   // Cargar las tallas disponibles según la prenda seleccionada
// Cargar las tallas disponibles según la prenda seleccionada
function cargarTallasPorPrenda() {
    let prenda = document.getElementById('prenda').value;
    let tallaSelect = document.getElementById('talla');
    let imagenContainer = document.getElementById('imagen-prenda');
    let imagen = document.getElementById('imagen-prenda-img');
    tallaSelect.innerHTML = '<option value="">Seleccione una talla</option>';
    
    // Si hay una prenda seleccionada
    if (prenda) {
        // Mostrar la imagen asociada a la prenda seleccionada
        let selectedOption = document.querySelector(`#prenda option[value="${prenda}"]`);
        let imagenSrc = selectedOption.getAttribute('data-imagen');
        imagen.src = imagenSrc;
        imagen.style.display = 'block';  // Mostrar la imagen

        // Cargar las tallas correspondientes a la prenda seleccionada
        fetch('cargar_tallas.php?prenda=' + prenda)
            .then(response => response.json())
            .then(data => {
                data.forEach(talla => {
                    tallaSelect.innerHTML += `<option value="${talla.id}">${talla.talla}</option>`;
                });
            })
            .catch(error => {
                console.error('Error al cargar tallas:', error);
                tallaSelect.innerHTML = '<option value="">Error al cargar tallas</option>';
            });
    } else {
        // Si no hay prenda seleccionada, ocultar la imagen
        imagen.style.display = 'none';
    }
}



// Cargar las medidas según la talla seleccionada
function cargarMedidasPorTalla() {
    let prenda = document.getElementById('prenda').value;
    let talla = document.getElementById('talla').value;

    if (prenda && talla) {
        fetch(`cargar_medidas.php?prenda=${prenda}&talla=${talla}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('pecho').value = data.pecho || '';
                document.getElementById('largo').value = data.largo || '';
                document.getElementById('manga').value = data.manga || '';
                document.getElementById('espalda').value = data.espalda || '';
            })
            .catch(error => console.error('Error al cargar medidas:', error));
    } else {
        console.warn('Debe seleccionar una prenda y una talla');
    }
}

// Cargar Materias Primas
function cargarMateriasPrimas() {
    let materiaSelect = document.getElementById('materia_prima');
    materiaSelect.innerHTML = '<option value="">Seleccione una materia prima</option>';

    fetch('cargar_materias_insumos.php?tipo=materias_primas')
        .then(response => response.json())
        .then(data => {
            data.forEach(materia => {
                materiaSelect.innerHTML += `<option value="${materia.id}">${materia.nombre}</option>`;
            });
        })
        .catch(error => console.error('Error al cargar materias primas:', error));
}

// Cargar Insumos
function cargarInsumos() {
    let insumoSelect = document.getElementById('insumo');
    insumoSelect.innerHTML = '<option value="">Seleccione un insumo</option>';

    fetch('cargar_materias_insumos.php?tipo=insumos')
        .then(response => response.json())
        .then(data => {
            data.forEach(insumo => {
                insumoSelect.innerHTML += `<option value="${insumo.id}">${insumo.nombre}</option>`;
            });
        })
        .catch(error => console.error('Error al cargar insumos:', error));
}

// Cargar ambos combos al cargar la página
document.addEventListener('DOMContentLoaded', () => {
    cargarMateriasPrimas();
    cargarInsumos();
});

function mostrarCantidadDisponible(tipo) {
    let selectElement = document.getElementById(tipo);
    let cantidadDisponible = selectElement.options[selectElement.selectedIndex].getAttribute('data-cantidad');

    if (tipo === 'materiasprimas') {
        document.getElementById('cantidadMateriasPrimas').innerText = cantidadDisponible || '-';
    } else if (tipo === 'insumos') {
        document.getElementById('cantidadInsumos').innerText = cantidadDisponible || '-';
    }
}

function validarCantidad(tipo) {
    let cantidadDisponible = parseFloat(
        document.getElementById(tipo).options[document.getElementById(tipo).selectedIndex].getAttribute('data-cantidad')
    );
    let cantidadIngresada = parseFloat(document.getElementById('cantidad_' + tipo).value);

    if (cantidadIngresada > cantidadDisponible) {
        alert(`La cantidad ingresada excede la cantidad disponible (${cantidadDisponible}).`);
        document.getElementById('cantidad_' + tipo).value = '';
    }
}

// Eventos para validar cantidad
document.getElementById('cantidad_materiasprimas').addEventListener('input', () => validarCantidad('materiasprimas'));
document.getElementById('cantidad_insumos').addEventListener('input', () => validarCantidad('insumos'));


function calcularSumaTalla() {
    // Obtener los valores de los campos de medidas y asegurarse de que son números
    let pecho = parseFloat(document.getElementById('pecho').value) || 0;
    let largo = parseFloat(document.getElementById('largo').value) || 0;
    let manga = parseFloat(document.getElementById('manga').value) || 0;
    let espalda = parseFloat(document.getElementById('espalda').value) || 0;

    // Calcular la suma total
    let sumaTotal = pecho + largo + manga + espalda;

    // Mostrar la suma en el campo correspondiente
    document.getElementById('totalTalla').textContent = sumaTotal;

    // Llamar a la función para actualizar el resultado de la multiplicación
    calcularMultiplicacion();
}

function calcularMultiplicacion() {
    // Obtener el valor del multiplicador y asegurarse de que sea un número
    let multiplicador = parseFloat(document.getElementById('multiplicador').value);

    // Si el multiplicador no es un número o es menor que 0, se establece en 1
    if (isNaN(multiplicador) || multiplicador < 0) {
        multiplicador = 1;
    }

    // Obtener la suma total
    let sumaTotal = parseFloat(document.getElementById('totalTalla').textContent) || 0;

    // Calcular el resultado de la multiplicación
    let resultado = sumaTotal * multiplicador;

    // Mostrar el resultado en el campo correspondiente
    document.getElementById('resultadoMultiplicacion').textContent = resultado;
}


   </script>
</body>
</html>
