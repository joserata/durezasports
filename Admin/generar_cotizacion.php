<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include '../conexion.php';
require '../vendor/autoload.php';

use Dompdf\Dompdf;

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    die("ID inválido");
}

/*
|--------------------------------------------------------------------------
| OBTENER COTIZACIÓN + PRENDA
|--------------------------------------------------------------------------
*/

$sql = "
SELECT
    c.id,
    c.correo,
    c.telefono,
    c.cantidad,
    c.fecha,
    c.estado,
    p.id AS prenda_id,
    p.nombre,
    p.referencia,
    p.precio
FROM cotizaciones c
INNER JOIN prendas p
    ON p.id = c.prenda_id
WHERE c.id = ?
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die(mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$cotizacion = mysqli_fetch_assoc($result);

if (!$cotizacion) {
    die("Cotización no encontrada");
}

/*
|--------------------------------------------------------------------------
| DATOS
|--------------------------------------------------------------------------
*/

$nombre_producto = $cotizacion['nombre'];
$referencia      = $cotizacion['referencia'];
$cantidad        = intval($cotizacion['cantidad']);
$precio          = floatval($cotizacion['precio']);
$correo          = $cotizacion['correo'];
$telefono        = $cotizacion['telefono'];

$total = $cantidad * $precio;

/*
|--------------------------------------------------------------------------
| LOGO (CORREGIDO - URL DIRECTA)
|--------------------------------------------------------------------------
*/

$logoSrc = 'https://durezasports.com/icons/logofactura.png';

/*
|--------------------------------------------------------------------------
| PDF
|--------------------------------------------------------------------------
*/

$dompdf = new Dompdf();

/* IMPORTANTE: permitir imágenes externas */
$dompdf->set_option('isRemoteEnabled', true);

$html = '

<style>

body{
    font-family: Arial, sans-serif;
    font-size:14px;
}

h1,h2,h3{
    text-align:center;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}

th,td{
    border:1px solid #000;
    padding:8px;
}

.info{
    margin-bottom:15px;
}

.total{
    text-align:right;
    margin-top:20px;
}

</style>

<div style="position: relative; width: 100%; height: 80px;">

    <div style="position:absolute; right:0; top:0;">
        <img src="'.$logoSrc.'" style="width:150px;">
    </div>

    <div style="text-align:center;">
        <h1 style="margin:0;">DUREZA SPORTS</h1>
        <h3 style="margin:0;">COTIZACIÓN COMERCIAL</h3>
    </div>

</div>

<div class="info">

<p><b>Correo:</b> '.$correo.'</p>
<p><b>Teléfono:</b> '.$telefono.'</p>
<p><b>Fecha:</b> '.$cotizacion['fecha'].'</p>

</div>

<table>

<tr>
<th>Referencia</th>
<th>Producto</th>
<th>Cantidad</th>
<th>Precio Unitario</th>
<th>Total</th>
</tr>

<tr>
<td>'.$referencia.'</td>
<td>'.$nombre_producto.'</td>
<td>'.$cantidad.'</td>
<td>$'.number_format($precio,0,',','.').'</td>
<td>$'.number_format($total,0,',','.').'</td>
</tr>

</table>

<div class="total">

<h2>TOTAL: $'.number_format($total,0,',','.').'</h2>

</div>

<p style="margin-top:40px;">
Gracias por confiar en Dureza Sports.
</p>

';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

/*
|--------------------------------------------------------------------------
| GUARDAR PDF
|--------------------------------------------------------------------------
*/

if (!file_exists('../cotizaciones_pdf')) {
    mkdir('../cotizaciones_pdf', 0755, true);
}

$archivo_pdf = '../cotizaciones_pdf/cotizacion_'.$id.'.pdf';

file_put_contents($archivo_pdf, $dompdf->output());

/*
|--------------------------------------------------------------------------
| ABRIR PDF
|--------------------------------------------------------------------------
*/

header('Location: '.$archivo_pdf);
exit;
?>