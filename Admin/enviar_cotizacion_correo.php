<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

include '../conexion.php';
require '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    die("ID inválido");
}

/*
|--------------------------------------------------------------------------
| OBTENER COTIZACIÓN
|--------------------------------------------------------------------------
*/

$sql = "
SELECT
    c.*,
    p.nombre,
    p.precio
FROM cotizaciones c
LEFT JOIN prendas p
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
| VALIDAR SI YA FUE ENVIADO
|--------------------------------------------------------------------------
*/

if (isset($cotizacion['correo_enviado']) && $cotizacion['correo_enviado'] == 1) {

    echo "
    <div style='padding:30px;font-family:Arial'>

        <h2 style='color:orange'>
            Esta cotización ya fue enviada
        </h2>

        <p>
            Correo: {$cotizacion['correo']}
        </p>

        <a href='lista_cotizaciones.php'
           style='background:#28a745;
                  color:#fff;
                  padding:10px 20px;
                  text-decoration:none;
                  border-radius:5px;'>
            Volver al listado
        </a>

    </div>
    ";

    exit;
}

$correo = $cotizacion['correo'];

$pdf = "../cotizaciones_pdf/cotizacion_" . $id . ".pdf";

if (!file_exists($pdf)) {

    die("
    Debe generar primero la cotización PDF.<br><br>

    <a href='generar_cotizacion.php?id=$id'>
        Generar PDF
    </a>
    ");
}

/*
|--------------------------------------------------------------------------
| ENVIAR CORREO
|--------------------------------------------------------------------------
*/

$mail = new PHPMailer(true);

try {

    $mail->isSMTP();

    $mail->SMTPDebug = 0;
    $mail->Debugoutput = 'html';

    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'js.caballero1@gmail.com';
    $mail->Password   = 'iajjturruogrtdvk';

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    $mail->CharSet = 'UTF-8';

    $mail->setFrom(
        'js.caballero1@gmail.com',
        'Dureza Sports'
    );

    $mail->addAddress($correo);

    $mail->addAttachment(
        $pdf,
        'Cotizacion_DurezaSports.pdf'
    );

    $mail->isHTML(true);

    $mail->Subject = 'Cotización Dureza Sports';

    $mail->Body = '
    <div style="font-family:Arial">

        <h2>Gracias por su interés</h2>

        <p>
            Adjuntamos la cotización solicitada en formato PDF.
        </p>

        <p>
            Nuestro equipo comercial se comunicará con usted.
        </p>

        <br>

        <strong>Dureza Sports</strong>

    </div>
    ';

    $mail->send();

    /*
    |--------------------------------------------------------------------------
    | ACTUALIZAR ESTADO Y MARCAR ENVÍO
    |--------------------------------------------------------------------------
    */

    $estado = "Enviada";

    $stmt2 = mysqli_prepare(
        $conn,
        "UPDATE cotizaciones
         SET estado = ?,
             correo_enviado = 1
         WHERE id = ?"
    );

    mysqli_stmt_bind_param(
        $stmt2,
        "si",
        $estado,
        $id
    );

    mysqli_stmt_execute($stmt2);

    mysqli_stmt_close($stmt2);

    echo "
    <div style='padding:30px;font-family:Arial'>

        <h2 style='color:green'>
            Cotización enviada correctamente
        </h2>

        <p>
            Destinatario: <strong>$correo</strong>
        </p>

        <p>
            PDF adjunto enviado correctamente.
        </p>

        <a href='lista_cotizaciones.php'
           style='background:#28a745;
                  color:white;
                  padding:10px 20px;
                  text-decoration:none;
                  border-radius:5px;'>

            Volver al listado

        </a>

    </div>
    ";

} catch (Exception $e) {

    echo "
    <div style='padding:30px;font-family:Arial'>

        <h2 style='color:red'>
            Error al enviar correo
        </h2>

        <p>
            {$mail->ErrorInfo}
        </p>

        <a href='lista_cotizaciones.php'
           style='background:#dc3545;
                  color:white;
                  padding:10px 20px;
                  text-decoration:none;
                  border-radius:5px;'>

            Volver

        </a>

    </div>
    ";
}

?>