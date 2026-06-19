<?php

session_start();

include 'header.php';
include 'conexion.php';

$carrito = $_SESSION['carrito_articulos'] ?? [];

$total = 0;

?>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

    <h2>
        🛒 Carrito de Artículos
    </h2>

    <a
        href="vaciar_carrito.php"
        class="btn btn-danger"
        onclick="return confirm('¿Desea vaciar todo el carrito?');">

        🗑 Vaciar Carrito

    </a>

</div>

    <?php if(empty($carrito)){ ?>

        <div class="alert alert-warning">

            No hay artículos en el carrito.

        </div>

        <a href="articulos.php" class="btn btn-dark">

            Volver a Artículos

        </a>

    <?php } else { ?>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">

                    <tr>

                        <th width="120">Imagen</th>
                        <th>Artículo</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th width="120">Acción</th>

                    </tr>

                </thead>

                <tbody>

                <?php foreach($carrito as $index => $item){

                    $subtotal = $item['precio'] * $item['cantidad'];

                    $total += $subtotal;
                ?>

                    <tr>

                        <!-- IMAGEN -->
                        <td class="text-center">

                            <?php if(!empty($item['imagen'])){ ?>

                                <img
                                    src="<?php echo htmlspecialchars($item['imagen']); ?>"
                                    alt="<?php echo htmlspecialchars($item['titulo']); ?>"
                                    style="
                                        width:80px;
                                        height:80px;
                                        object-fit:cover;
                                        border-radius:6px;
                                        border:1px solid #ddd;
                                    ">

                            <?php } else { ?>

                                <span class="text-muted">
                                    Sin imagen
                                </span>

                            <?php } ?>

                        </td>

                        <!-- TITULO -->
                        <td>

                            <?php echo htmlspecialchars($item['titulo']); ?>

                        </td>

                        <!-- PRECIO -->
                        <td>

                            $<?php echo number_format($item['precio'],0,',','.'); ?>

                        </td>

                        <!-- CANTIDAD -->
                        <td>

    <input
        type="number"
        min="1"
        value="<?php echo $item['cantidad']; ?>"
        class="form-control cantidad-articulo"
        data-id="<?php echo $item['id']; ?>"
        data-precio="<?php echo $item['precio']; ?>"
        style="width:90px;">

</td>

                        <!-- SUBTOTAL -->
                        <td
    class="subtotal-articulo"
    data-id="<?php echo $item['id']; ?>">

    $<?php echo number_format($subtotal,0,',','.'); ?>

</td>

                        <!-- ELIMINAR -->
                        <td>

                            <a
    href="eliminar_carrito.php?i=<?php echo $index; ?>"
    class="btn btn-danger btn-sm"
    title="Eliminar artículo"
    onclick="return confirm('¿Eliminar artículo del carrito?')">

    🗑️

</a>

                        </td>

                    </tr>

                <?php } ?>

                </tbody>

                <tfoot>

                    <tr>

                        <th colspan="4" class="text-end">

                            TOTAL

                        </th>

                        <th id="total-general">

    $<?php echo number_format($total,0,',','.'); ?>

</th>

                        <th></th>

                    </tr>

                </tfoot>

            </table>

        </div>

       

<div class="row mt-4">

    <div class="col-md-6">

        <a href="articulos.php"
           class="btn btn-secondary btn-lg">

            ← Seguir Comprando

        </a>

    </div>

    <div class="col-md-6 text-end">

        <div style="
            display:inline-block;
            border:1px solid #ddd;
            border-radius:10px;
            padding:20px;
            background:#fff;
            min-width:280px;
        ">

            <h4 class="mb-3">
                Total a Pagar
            </h4>

            <h2
    id="total-pagar"
    class="text-success mb-3">

    $<?php echo number_format($total,0,',','.'); ?>

</h2>

            <a href="pagar_compra.php"
               class="btn btn-success">

                💳 Ir a Pagar

            </a>

        </div>

    </div>

</div>

                </form>

            </div>

        </div>

    <?php } ?>

</div>
<script>

function formatoPesos(valor){

    return '$' + Number(valor).toLocaleString('es-CO');

}

document.querySelectorAll('.cantidad-articulo')
.forEach(function(input){

    input.addEventListener('change', function(){

        let cantidad = parseInt(this.value) || 1;

        if(cantidad < 1){

            cantidad = 1;
            this.value = 1;

        }

        let precio = parseFloat(this.dataset.precio);
        let id = this.dataset.id;

        let subtotal = precio * cantidad;

        let celdaSubtotal =
        document.querySelector(
            '.subtotal-articulo[data-id="'+id+'"]'
        );

        if(celdaSubtotal){

            celdaSubtotal.innerHTML =
            formatoPesos(subtotal);

        }

        recalcularTotal();

        /*
        |--------------------------------------------------------------------------
        | GUARDAR EN SESSION PHP
        |--------------------------------------------------------------------------
        */

        let datos = new FormData();

        datos.append('id', id);
        datos.append('cantidad', cantidad);

        fetch('actualizar_cantidad_carrito.php', {

            method: 'POST',
            body: datos

        })
        .then(response => response.json())
        .then(data => {

            console.log(data);

        })
        .catch(error => {

            console.error(error);

        });

    });

});

function recalcularTotal(){

    let total = 0;

    document.querySelectorAll('.cantidad-articulo')
    .forEach(function(input){

        let precio =
        parseFloat(input.dataset.precio);

        let cantidad =
        parseInt(input.value) || 1;

        total += precio * cantidad;

    });

    document.getElementById(
        'total-general'
    ).innerHTML = formatoPesos(total);

    document.getElementById(
        'total-pagar'
    ).innerHTML = formatoPesos(total);

}

</script>

<?php include 'footer.php'; ?>