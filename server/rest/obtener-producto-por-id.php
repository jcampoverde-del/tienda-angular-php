<?php
$id_producto = $_GET["id"];
require("../conexion/conexion.php");
$producto = R::getRow("select * from productos where id = ?", [$id_producto]);
// se le anaden los nombres de sus imagenes, igual que en obtener-productos.php
if ($producto) {
    $producto["imagenes"] = R::getCol("select archivo from imagenes where producto_id = ? order by orden", [$id_producto]);
}
echo json_encode($producto);
