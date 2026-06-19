<?php
include '../conexion.php';
session_start();

$id = $_GET['id'] ?? null;
if (!$id) {
    die("ID de pedido no especificado.");
}

/* =========================
   DATOS PARA FORMULARIOS
========================= */
$usuarios_result = mysqli_query($conn, "SELECT id, nombre FROM usuarios");
$prendas_result  = mysqli_query($conn, "SELECT id, nombre FROM prendas");

/* =========================
   ACTUALIZAR PEDIDO
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $usuario_id = $_POST['usuario_id'] ?: null;
    $estado     = $_POST['estado'];
    $items      = json_decode($_POST['items'], true);

    $sql = "UPDATE pedidos SET usuario_id=?, estado=? WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "isi", $usuario_id, $estado, $id);

    if (mysqli_stmt_execute($stmt)) {

        mysqli_query($conn, "DELETE FROM detallepedidos WHERE pedido_id=$id");

        $stmt_det = mysqli_prepare(
            $conn,
            "INSERT INTO detallepedidos (pedido_id, prenda_id, talla_id, cantidad)
             VALUES (?,?,?,?)"
        );

        foreach ($items as $it) {
            mysqli_stmt_bind_param(
                $stmt_det,
                "iiii",
                $id,
                $it['prenda_id'],
                $it['talla_id'],
                $it['cantidad']
            );
            mysqli_stmt_execute($stmt_det);
        }

        $_SESSION['message'] = "Pedido actualizado correctamente.";
        $_SESSION['message_type'] = "success";
        header("Location: read_pedidos.php");
        exit;
    }
}

/* =========================
   PEDIDO ACTUAL
========================= */
$stmt = mysqli_prepare($conn, "SELECT * FROM pedidos WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$pedido = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

/* =========================
   DETALLES ACTUALES
========================= */
$detalles = mysqli_query(
    $conn,
    "SELECT prenda_id, talla_id, cantidad FROM detallepedidos WHERE pedido_id=$id"
);
$existing_items = mysqli_fetch_all($detalles, MYSQLI_ASSOC);
?>

<?php include '../header.php'; ?>

<div class="admin-wrapper">
<?php include 'sidebar.php'; ?>

<div class="admin-content container-fluid mt-4">

<div class="card shadow-sm">
<div class="card-header bg-primary text-white">
    <h5 class="mb-0">✏️ Editar Pedido #<?= $id ?></h5>
</div>

<div class="card-body">

<?php if (isset($_SESSION['message'])): ?>
<div class="alert alert-<?= $_SESSION['message_type'] ?>">
    <?= $_SESSION['message']; unset($_SESSION['message']); ?>
</div>
<?php endif; ?>

<form method="post">

<div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label">Usuario</label>
        <select name="usuario_id" class="form-select">
            <option value="">-- Opcional --</option>
            <?php while($u = mysqli_fetch_assoc($usuarios_result)): ?>
                <option value="<?= $u['id'] ?>" <?= $u['id']==$pedido['usuario_id']?'selected':'' ?>>
                    <?= $u['nombre'] ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Estado</label>
        <select name="estado" class="form-select">
            <?php foreach(['pendiente','en_proceso','completado','cancelado'] as $e): ?>
                <option value="<?= $e ?>" <?= $pedido['estado']==$e?'selected':'' ?>>
                    <?= ucfirst(str_replace('_',' ',$e)) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<hr>

<h6>🧾 Detalles del Pedido</h6>

<div id="order-items-container"></div>

<button type="button" id="add-item" class="btn btn-outline-primary btn-sm mb-3">
➕ Agregar Prenda
</button>

<input type="hidden" name="items" id="items">

<div class="text-end">
    <button class="btn btn-success">💾 Guardar</button>
    <a href="read_pedidos.php" class="btn btn-secondary btn-sm">↩ Volver</a>
</div>

</form>
</div>
</div>
</div>
</div>

<script>
const prendas = <?= json_encode(mysqli_fetch_all($prendas_result, MYSQLI_ASSOC)); ?>;
const existentes = <?= json_encode($existing_items); ?>;
const cont = document.getElementById('order-items-container');

function fila(p='', t='', c=1){
    const d=document.createElement('div');
    d.className='card p-2 mb-2';
    d.innerHTML=`
    <div class="row g-2 align-items-center">
        <div class="col-md-4">
            <select class="form-select prenda">
                <option value="">Prenda</option>
                ${prendas.map(x=>`<option value="${x.id}" ${x.id==p?'selected':''}>${x.nombre}</option>`).join('')}
            </select>
        </div>
        <div class="col-md-4">
            <select class="form-select talla"></select>
        </div>
        <div class="col-md-2">
            <input type="number" class="form-control cantidad" value="${c}" min="1">
        </div>
        <div class="col-md-2 text-end">
            <button type="button" class="btn btn-danger btn-sm">🗑</button>
        </div>
    </div>`;

    d.querySelector('button').onclick=()=>d.remove();

    d.querySelector('.prenda').onchange=e=>{
        fetch(`get_tallas.php?id_prenda=${e.target.value}`)
        .then(r=>r.json()).then(data=>{
            const s=d.querySelector('.talla');
            s.innerHTML='<option value="">Talla</option>';
            data.forEach(x=>{
                s.innerHTML+=`<option value="${x.id_talla}" ${x.id_talla==t?'selected':''}>${x.nombre_talla}</option>`;
            });
        });
    };

    if(p) d.querySelector('.prenda').dispatchEvent(new Event('change'));
    cont.appendChild(d);
}

existentes.forEach(i=>fila(i.prenda_id,i.talla_id,i.cantidad));
if(!existentes.length) fila();

document.getElementById('add-item').onclick=()=>fila();

document.querySelector('form').onsubmit=()=>{
    const arr=[];
    cont.querySelectorAll('.card').forEach(c=>{
        const p=c.querySelector('.prenda').value;
        const t=c.querySelector('.talla').value;
        const q=c.querySelector('.cantidad').value;
        if(p&&t&&q) arr.push({prenda_id:+p,talla_id:+t,cantidad:+q});
    });
    document.getElementById('items').value=JSON.stringify(arr);
};
</script>

<?php include '../footer.php'; ?>