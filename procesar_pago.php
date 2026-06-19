<?php
session_start();
include('conexion.php');
include('header.php');

// 🔐 Debe estar logueado
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// 🛒 Obtener carrito
$carrito = $_SESSION['carrito_articulos'] ?? [];

// ❌ Si no hay productos
if (empty($carrito)) {
?>
<div class="container mt-5">
    <div class="alert alert-warning">
        No hay artículos en el carrito.
    </div>
    <a href="articulos.php" class="btn btn-dark">
        Volver a comprar
    </a>
</div>
<?php
include('footer.php');
exit;
}

// 💰 Calcular total
$total = 0;
foreach ($carrito as $item) {
    $total += $item['precio'] * $item['cantidad'];
}

// 📌 Método de pago
$medio_pago = $_POST['medio_pago'] ?? '';
if (!$medio_pago) {
    header("Location: pagar_compra.php");
    exit;
}

// 📌 Estado de transacción simulado
$estado = "PENDIENTE DE VERIFICACIÓN";
$codigo_transaccion = strtoupper(uniqid("TX-"));
?>

<div class="container mt-5 mb-5">

    <div class="card shadow">

        <div class="card-header bg-dark text-white">
            💳 Resumen de Transacción
        </div>

        <div class="card-body">

            <h4 class="mb-3">✔ Pago recibido (simulación)</h4>

            <p><strong>Código de transacción:</strong> <?php echo $codigo_transaccion; ?></p>

            <p><strong>Usuario:</strong> <?php echo $_SESSION['user_name']; ?></p>

            <p><strong>Método de pago:</strong> <?php echo $medio_pago; ?></p>

            <p><strong>Estado:</strong>
                <span class="badge bg-warning text-dark">
                    <?php echo $estado; ?>
                </span>
            </p>

            <hr>

            <h5>🛒 Detalle del pedido</h5>

            <?php foreach ($carrito as $item) { ?>

                <div class="d-flex justify-content-between">
                    <span>
                        <?php echo $item['titulo']; ?> x <?php echo $item['cantidad']; ?>
                    </span>

                    <strong>
                        $<?php echo number_format($item['precio'] * $item['cantidad'], 0, ',', '.'); ?>
                    </strong>
                </div>

            <?php } ?>

            <hr>

            <h4 class="text-success">
                Total: $<?php echo number_format($total, 0, ',', '.'); ?>
            </h4>

            <hr>

            <!-- 🔄 Verificación simulada -->
            <form method="POST" action="verificar_transaccion.php">

                <input type="hidden" name="codigo" value="<?php echo $codigo_transaccion; ?>">
                <input type="hidden" name="total" value="<?php echo $total; ?>">

                <button type="submit" class="btn btn-primary w-100">
                    🔎 Verificar transacción
                </button>

            </form>

            <a href="articulos.php" class="btn btn-dark w-100 mt-2">
                Volver a la tienda
            </a>

        </div>

    </div>

</div>

<?php include('footer.php'); ?>