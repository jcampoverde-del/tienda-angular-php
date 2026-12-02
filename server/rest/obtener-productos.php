<?php
require "../conexion/conexion.php";
header("Content-Type: application/json; charset=utf-8");

$productos = R::getAll("select * from productos order by id desc");

// A cada producto se le anade la lista de sus imagenes
foreach ($productos as &$p) {
    $p["imagenes"] = R::getCol("select archivo from imagenes where producto_id = ? order by orden", [$p["id"]]);
}
unset($p);

echo json_encode($productos);
