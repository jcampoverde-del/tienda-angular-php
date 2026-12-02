<?php
// Cambia la cantidad de un producto del carrito: {"id": 5, "cantidad": 3}
// Si la cantidad es 0 el producto se quita del carrito.
require "carrito_comun.php";
require "../conexion/conexion.php";

$jsonInfo = leer_json();
$id = leer_id($jsonInfo->id ?? null);
$cantidad = filter_var($jsonInfo->cantidad ?? null, FILTER_VALIDATE_INT, ["options" => ["min_range" => 0]]);

if ($id === false || $cantidad === false) {
    responder(false, "Datos no válidos.");
}

$posicion = posicion_en_carrito($id);
if ($posicion < 0) {
    responder(false, "Ese producto no está en la cesta.");
}

if ($cantidad === 0) {
    array_splice($_SESSION["carrito"], $posicion, 1);
    responder(true, "Producto quitado de la cesta.");
}

$stock = (int) R::getCell("select stock from productos where id = ?", [$id]);
if ($cantidad > $stock) {
    // Se ajusta al maximo disponible
    $_SESSION["carrito"][$posicion][1] = max(1, $stock);
    responder(false, "Solo hay $stock unidad" . ($stock === 1 ? "" : "es") . " disponibles.");
}

$_SESSION["carrito"][$posicion][1] = $cantidad;
responder(true, "Cantidad actualizada.");
