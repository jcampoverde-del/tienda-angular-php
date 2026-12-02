<?php
// Quita un producto del carrito: {"id": 5}
require "carrito_comun.php";

$jsonInfo = leer_json();
$id = leer_id($jsonInfo->id ?? null);
if ($id === false) {
    responder(false, "Datos no válidos.");
}

$posicion = posicion_en_carrito($id);
if ($posicion < 0) {
    responder(false, "Ese producto no está en la cesta.");
}

array_splice($_SESSION["carrito"], $posicion, 1);
responder(true, "Producto quitado de la cesta.");
