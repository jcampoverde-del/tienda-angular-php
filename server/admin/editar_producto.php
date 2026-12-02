<?php
// Muestra el formulario de edicion con los datos actuales del producto.
// Tambien lo incluye actualizar_producto.php cuando hay errores
// ($errores, $old, $marcadasBorrar ya vienen definidos).
require_once "../conexion/conexion.php";
require_once "funciones_imagen.php";

$idProducto = filter_var($_GET["idProducto"] ?? "", FILTER_VALIDATE_INT, [
    "options" => ["min_range" => 1]
]);
$producto = $idProducto !== false
    ? R::getRow("select * from productos where id = ?", [$idProducto])
    : null;

if (!$producto) {
    header("Location: gestionar_productos.php?error=noexiste");
    exit;
}

if (!isset($old)) {
    // Primera carga: los valores salen de la base de datos
    $old = $producto;
    foreach (["precio", "peso"] as $campo) {
        if ($old[$campo] !== null && $old[$campo] !== "") {
            $old[$campo] = number_format((float) $old[$campo], 2, ".", "");
        }
    }
    // El input datetime-local espera el formato 2025-01-31T18:30:00
    $old["fecha_creacion"] = $producto["fecha_creacion"]
        ? date("Y-m-d\TH:i:s", strtotime($producto["fecha_creacion"]))
        : "";
}

$imagenesActuales = R::getAll(
    "select id, archivo from imagenes where producto_id = ? order by orden, id",
    [$idProducto]
);

$modo = "editar";
$titulo = "Editar producto #$idProducto";
$accion = "actualizar_producto.php?idProducto=$idProducto";
$errores = $errores ?? [];
$marcadasBorrar = $marcadasBorrar ?? [];

require "form_producto.php";
