<?php
//vamos a gurdar los productos en sesion
//para usar la sesion en php antes de mandar nada
//al usuario tiene que estar esto (session_start esta en carrito_comun.php):
require "carrito_comun.php";
require "../conexion/conexion.php";

// Los datos llegan en el cuerpo de la peticion POST como JSON: {"id": 5, "cantidad": 1}
$jsonInfo = leer_json();
$id = leer_id($jsonInfo->id ?? null);
$cantidad = filter_var($jsonInfo->cantidad ?? 1, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);

if ($id === false || $cantidad === false) {
    responder(false, "Datos no válidos.");
}

$producto = R::getRow("select nombre, stock from productos where id = ?", [$id]);
if (!$producto) {
    responder(false, "El producto no existe.");
}

//ver si el producto a agregar ya esta en sesion
$posicion = posicion_en_carrito($id);
$yaEnCarrito = $posicion >= 0 ? $_SESSION["carrito"][$posicion][1] : 0;

// No se puede meter en el carrito mas unidades de las que hay en stock
if ($yaEnCarrito + $cantidad > (int) $producto["stock"]) {
    $quedan = max(0, (int) $producto["stock"] - $yaEnCarrito);
    responder(false, $quedan > 0
        ? "Solo puedes añadir $quedan unidad" . ($quedan === 1 ? "" : "es") . " más de «{$producto["nombre"]}»."
        : "Ya tienes en la cesta todo el stock de «{$producto["nombre"]}».");
}

if ($posicion >= 0) {
    // ya estaba: se suma la cantidad
    $_SESSION["carrito"][$posicion][1] += $cantidad;
} else {
    array_push($_SESSION["carrito"], array($id, $cantidad));
}

responder(true, "«{$producto["nombre"]}» añadido a la cesta.");
