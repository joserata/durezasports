<?php

session_start();

header('Content-Type: application/json');

$id      = intval($_POST['id'] ?? 0);
$titulo  = $_POST['titulo'] ?? '';
$precio  = floatval($_POST['precio'] ?? 0);
$imagen  = $_POST['imagen'] ?? '';



if($id <= 0){

    echo json_encode([
        'ok' => false,
        'mensaje' => 'ID inválido'
    ]);

    exit;
}

if(!isset($_SESSION['carrito_articulos'])){

    $_SESSION['carrito_articulos'] = [];
}

/*
|--------------------------------------------------------------------------
| SI YA EXISTE SUMA CANTIDAD
|--------------------------------------------------------------------------
*/

if(isset($_SESSION['carrito_articulos'][$id])){

    $_SESSION['carrito_articulos'][$id]['cantidad']++;

}else{

    $_SESSION['carrito_articulos'][$id] = [

        'id'       => $id,
        'titulo'   => $titulo,
        'precio'   => $precio,
        'imagen'   => $imagen,
        'cantidad' => 1

    ];
}

/*
|--------------------------------------------------------------------------
| TOTAL ITEMS
|--------------------------------------------------------------------------
*/

$cantidad_total = 0;

foreach($_SESSION['carrito_articulos'] as $item){

    $cantidad_total += $item['cantidad'];

}

echo json_encode([

    'ok' => true,
    'cantidad_total' => $cantidad_total

]);

exit;