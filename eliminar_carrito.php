<?php

session_start();

$indice = $_GET['i'] ?? null;

if(
    isset($_SESSION['carrito_articulos'][$indice])
){
    unset($_SESSION['carrito_articulos'][$indice]);

    $_SESSION['carrito_articulos'] =
    array_values($_SESSION['carrito_articulos']);
}

header('Location: carrito_articulos.php');
exit;