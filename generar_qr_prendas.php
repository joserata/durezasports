<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'conexion.php';

require_once __DIR__ . '/vendor/autoload.php';

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

$sql = "SELECT id,nombre FROM prendas";

$result = $conn->query($sql);

$writer = new PngWriter();

$total = 0;

while ($row = $result->fetch_assoc()) {

    $id = $row['id'];

    $codigo_unico = 'PRE' . str_pad($id, 6, '0', STR_PAD_LEFT);

    $url = "https://durezasports.com/detalle_uniforme.php?id=".$id;

    $archivo_qr = __DIR__ . "/qr/prenda_" . $id . ".png";

    if (!file_exists($archivo_qr)) {

        $qrCode = new QrCode($url);

        $resultQr = $writer->write($qrCode);

        $resultQr->saveToFile($archivo_qr);
    }

    $ruta_bd = "qr/prenda_" . $id . ".png";

    $stmt = $conn->prepare("
        UPDATE prendas
        SET codigo_qr = ?,
            codigo_unico = ?
        WHERE id = ?
    ");

    $stmt->bind_param(
        "ssi",
        $ruta_bd,
        $codigo_unico,
        $id
    );

    $stmt->execute();

    echo "Procesado: " . $codigo_unico . "<br>";

    $total++;
}

echo "<hr>";
echo "Total procesados: " . $total;