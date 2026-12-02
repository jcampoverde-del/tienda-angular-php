<?php
// Devuelve los productos del carrito con su cantidad:
require "carrito_comun.php";

if (count($_SESSION["carrito"]) === 0) {
    echo json_encode(array());
    exit;
}

require "../conexion/conexion.php";
$ids = array();
$cantidades = array();

foreach ($_SESSION["carrito"] as $elemento) {
    array_push($ids, (int) $elemento[0]);
    $cantidades[$elemento[0]] = $elemento[1];
}

// Un "?" por cada id para que la consulta sea segura: "?,?,?"
$huecos = implode(",", array_fill(0, count($ids), "?"));
$sql = "select p.*, (select archivo from imagenes where producto_id = p.id order by orden limit 1) as imagen
        from productos p where p.id in ($huecos)";
$productos = R::getAll($sql, $ids);

// Se indexan por id porque la base de datos no los devuelve en el orden del carrito
$porId = array();
foreach ($productos as $producto) {
    $porId[$producto["id"]] = $producto;
}

$respuesta = array();
foreach ($ids as $id) {
    if (!isset($porId[$id])) {
        // El producto se borro desde la administracion: se quita del carrito
        $_SESSION["carrito"] = array_values(array_filter($_SESSION["carrito"], fn($p) => $p[0] != $id));
        continue;
    }
    array_push($respuesta, array("producto" => $porId[$id], "cantidad" => $cantidades[$id]));
}

echo json_encode($respuesta);
