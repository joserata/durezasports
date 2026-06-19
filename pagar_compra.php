<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = 'pagar_compra.php';
    header("Location: login.php");
    exit;
}

include 'header.php';

$carrito = $_SESSION['carrito_articulos'] ?? [];

$total = 0;

foreach($carrito as $item){

    $total += $item['precio'] * $item['cantidad'];
}

if(empty($carrito)){
?>

<div class="container mt-5">

    <div class="alert alert-warning">

        No hay artículos para pagar.

    </div>

    <a href="articulos.php" class="btn btn-dark">

        Volver a Artículos

    </a>

</div>

<?php
include 'footer.php';
exit;
}
?>

<div class="container mt-5 mb-5">

    <h2 class="mb-4">

        💳 Finalizar Compra

    </h2>

    <div class="row">

        <div class="col-md-7">

            <div class="card shadow">

                <div class="card-header bg-dark text-white">

                    Seleccione Método de Pago

                </div>

                <div class="card-body">

                    <form action="procesar_pago.php" method="POST">

                        <div class="form-check mb-3">

                            <input
                                class="form-check-input"
                                type="radio"
                                name="medio_pago"
                                value="Nequi"
                                required>

                            <label class="form-check-label">

                                📱 Nequi

                            </label>

                        </div>

                        <div class="form-check mb-3">

                            <input
                                class="form-check-input"
                                type="radio"
                                name="medio_pago"
                                value="Daviplata">

                            <label class="form-check-label">

                                💰 Daviplata

                            </label>

                        </div>

                        <div class="form-check mb-3">

                            <input
                                class="form-check-input"
                                type="radio"
                                name="medio_pago"
                                value="Tarjeta Debito">

                            <label class="form-check-label">

                                💳 Tarjeta Débito

                            </label>

                        </div>

                        <div class="form-check mb-3">

                            <input
                                class="form-check-input"
                                type="radio"
                                name="medio_pago"
                                value="Tarjeta Credito">

                            <label class="form-check-label">

                                💳 Tarjeta Crédito

                            </label>

                        </div>

                        <hr>

                        <button
                            type="submit"
                            class="btn btn-success btn-lg">

                            Confirmar Pago

                        </button>

                    </form>

                </div>

            </div>

        </div>

        <div class="col-md-5">

            <div class="card shadow">

                <div class="card-header bg-success text-white">

                    Resumen del Pedido

                </div>

                <div class="card-body">

                    <?php foreach($carrito as $item){ ?>

                        <div class="d-flex justify-content-between mb-2">

                            <span>

                                <?php echo $item['titulo']; ?>
                                x <?php echo $item['cantidad']; ?>

                            </span>

                            <strong>

                                $<?php echo number_format(
                                    $item['precio'] * $item['cantidad'],
                                    0,
                                    ',',
                                    '.'
                                ); ?>

                            </strong>

                        </div>

                    <?php } ?>

                    <hr>

                    <h3 class="text-success">

                        Total:
                        $<?php echo number_format($total,0,',','.'); ?>

                    </h3>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include 'footer.php'; ?>