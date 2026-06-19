<?php

session_start();

unset($_SESSION['carrito_articulos']);

header("Location: carrito_articulos.php");

exit;