<?php

session_start();

header('Content-Type: application/json');

$id = intval($_POST['id'] ?? 0);
$cantidad = intval($_POST['cantidad'] ?? 1);

if($id <= 0){

    echo json_encode([
        'ok' => false
    ]);

    exit;
}

if($cantidad < 1){
    $cantidad = 1;
}

if(isset($_SESSION['carrito_articulos'][$id])){

    $_SESSION['carrito_articulos'][$id]['cantidad'] =
    $cantidad;

}

echo json_encode([
    'ok' => true
]);