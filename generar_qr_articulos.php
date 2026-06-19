<?php

include 'conexion.php';

$sql = "SELECT id,titulo FROM articulos";

$result = $conn->query($sql);

$total = 0;

while($row = $result->fetch_assoc()){

    $id = $row['id'];

    $codigo_unico = 'ART' . str_pad($id, 6, '0', STR_PAD_LEFT);

    $url = "https://durezasports.com/articulo_detalle.php?id=".$id;

    $qrFile = "qr_articulos/articulo_".$id.".png";

    $qrApi = "https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=".urlencode($url);

    file_put_contents($qrFile, file_get_contents($qrApi));

    $stmt = $conn->prepare("
        UPDATE articulos
        SET codigo_qr=?,
            codigo_unico=?
        WHERE id=?
    ");

    $stmt->bind_param(
        "ssi",
        $qrFile,
        $codigo_unico,
        $id
    );

    $stmt->execute();

    $total++;
}

echo "QR generados: ".$total;

?>