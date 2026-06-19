<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
    header("Pragma: no-cache");
    header("Location: /");
    exit;
}
include '../conexion.php';

/* =========================
   CARGAR USUARIOS
========================= */
$usuarios_query = "SELECT id, nombre FROM usuarios";
$usuarios_result = mysqli_query($conn, $usuarios_query);

/* =========================
   CARGAR PRENDAS
========================= */
$prendas_query = "SELECT id, nombre FROM prendas";
$prendas_result = mysqli_query($conn, $prendas_query);

/* =========================
   PROCESAR FORMULARIO
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $usuario_id = !empty($_POST['usuario_id']) ? $_POST['usuario_id'] : null;
    $estado = $_POST['estado'];
    $items = json_decode($_POST['items'], true);

    $sql_pedido = "INSERT INTO pedidos (usuario_id, estado) VALUES (?, ?)";
    $stmt_pedido = mysqli_prepare($conn, $sql_pedido);
    mysqli_stmt_bind_param($stmt_pedido, "is", $usuario_id, $estado);

    if (mysqli_stmt_execute($stmt_pedido)) {

        $pedido_id = mysqli_insert_id($conn);

        $sql_detalle = "INSERT INTO detallepedidos (pedido_id, prenda_id, talla_id, cantidad)
                        VALUES (?, ?, ?, ?)";
        $stmt_detalle = mysqli_prepare($conn, $sql_detalle);

        foreach ($items as $item) {
            mysqli_stmt_bind_param(
                $stmt_detalle,
                "iiii",
                $pedido_id,
                $item['prenda_id'],
                $item['talla_id'],
                $item['cantidad']
            );
            mysqli_stmt_execute($stmt_detalle);
        }

        mysqli_stmt_close($stmt_detalle);

        session_start();
        $_SESSION['message'] = "Pedido creado exitosamente.";
        $_SESSION['message_type'] = "success";
        header("Location: read_pedidos.php");
        exit();
    } else {
        $message = "Error al crear pedido.";
        $message_type = "danger";
    }

    mysqli_stmt_close($stmt_pedido);
}
?>

<?php include '../header.php'; ?>

<style>
    .card {
        border-radius: 12px;
        box-shadow: 0 6px 18px rgba(0,0,0,.08);
        border: none;
    }

    .item-row {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 10px;
    }

    .btn-xs {
        padding: 4px 8px;
        font-size: 12px;
    }
</style>

<div class="admin-wrapper">
<?php include 'sidebar.php'; ?>

<div class="admin-content">
<div class="container-fluid mt-4">

<h3 class="mb-4">📦 Crear Nuevo Pedido</h3>

<?php if (isset($message)): ?>
<div class="alert alert-<?= $message_type; ?>">
    <?= $message; ?>
</div>
<?php endif; ?>

<form method="post">

<!-- =========================
     DATOS GENERALES
========================= -->
<div class="card mb-4">
    <div class="card-body">
        <h5 class="mb-3">🧾 Información del Pedido</h5>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Usuario</label>
                <select class="form-control" name="usuario_id">
                    <option value="">— Seleccionar usuario (opcional) —</option>
                    <?php while ($u = mysqli_fetch_assoc($usuarios_result)): ?>
                        <option value="<?= $u['id']; ?>">
                            <?= htmlspecialchars($u['nombre']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>Estado</label>
                <select class="form-control" name="estado" required>
                    <option value="pendiente">Pendiente</option>
                    <option value="en_proceso">En proceso</option>
                    <option value="completado">Completado</option>
                    <option value="cancelado">Cancelado</option>
                </select>
            </div>
        </div>
    </div>
</div>

<!-- =========================
     DETALLES
========================= -->
<div class="card mb-4">
    <div class="card-body">
        <h5 class="mb-3">👕 Detalles del Pedido</h5>

        <div id="order-items-container"></div>

        <button type="button" class="btn btn-outline-primary btn-sm mt-2" id="add-item-btn">
            ➕ Agregar Prenda
        </button>
    </div>
</div>

<input type="hidden" name="items" id="items-input">

<div class="d-flex gap-2">
    <button class="btn btn-primary">💾 Crear Pedido</button>
    <a href="read_pedidos.php" class="btn btn-secondary">↩ Volver</a>
</div>

</form>

</div>
</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    const prendas = <?php mysqli_data_seek($prendas_result, 0);
        echo json_encode(mysqli_fetch_all($prendas_result, MYSQLI_ASSOC)); ?>;

    const container = document.getElementById('order-items-container');
    const itemsInput = document.getElementById('items-input');

    function addRow() {
        const div = document.createElement('div');
        div.className = 'item-row row align-items-end';

        div.innerHTML = `
            <div class="col-md-4 mb-2">
                <label>Prenda</label>
                <select class="form-control item-prenda">
                    <option value="">Seleccione</option>
                    ${prendas.map(p => `<option value="${p.id}">${p.nombre}</option>`).join('')}
                </select>
            </div>

            <div class="col-md-3 mb-2">
                <label>Talla</label>
                <select class="form-control item-talla">
                    <option value="">Seleccione</option>
                </select>
            </div>

            <div class="col-md-3 mb-2">
                <label>Cantidad</label>
                <input type="number" class="form-control item-cantidad" min="1">
            </div>

            <div class="col-md-2 text-end">
                <button type="button" class="btn btn-danger btn-xs remove">🗑</button>
            </div>
        `;

        container.appendChild(div);

        div.querySelector('.remove').onclick = () => div.remove();

        div.querySelector('.item-prenda').onchange = function () {
            const tallaSelect = div.querySelector('.item-talla');
            tallaSelect.innerHTML = '<option>Cargando...</option>';

            fetch(`get_tallas.php?id_prenda=${this.value}`)
                .then(r => r.json())
                .then(data => {
                    tallaSelect.innerHTML = '<option value="">Seleccione</option>';
                    data.forEach(t =>
                        tallaSelect.innerHTML += `<option value="${t.id_talla}">${t.nombre_talla}</option>`
                    );
                });
        };
    }

    function updateItems() {
        const items = [];
        document.querySelectorAll('.item-row').forEach(r => {
            const p = r.querySelector('.item-prenda').value;
            const t = r.querySelector('.item-talla').value;
            const c = r.querySelector('.item-cantidad').value;
            if (p && t && c) items.push({ prenda_id: +p, talla_id: +t, cantidad: +c });
        });
        itemsInput.value = JSON.stringify(items);
    }

    document.getElementById('add-item-btn').onclick = addRow;
    document.querySelector('form').onsubmit = updateItems;

    addRow();
});
</script>

<?php mysqli_close($conn); ?>
<?php include '../footer.php'; ?>