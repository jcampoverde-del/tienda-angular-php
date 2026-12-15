<?php

session_start();
require("../conexion/conexion.php");

// Responde con un mensaje y termina
function error_pedido($mensaje) {
    echo json_encode($mensaje);
    exit;
}

$jsonInfo = json_decode(file_get_contents("php://input"));
if (!is_object($jsonInfo)) {
    error_pedido("Los datos del pedido no son válidos");
}

if (!isset($_SESSION["carrito"]) || count($_SESSION["carrito"]) == 0) {
    error_pedido("El carrito está vacío");
}

// ---------- Validar los datos de envio ----------
// campo => [nombre para el mensaje, minimo de caracteres, maximo (el de la columna en la tabla)]
$campos = [
    "nombre_completo" => ["el nombre completo", 3, 150],
    "direccion"       => ["la dirección", 5, 255],
    "codigo_postal"   => ["el código postal", 3, 15],
    "pais"            => ["el país", 2, 100],
];
$datos = [];
foreach ($campos as $campo => [$nombre, $min, $max]) {
    $valor = trim((string) ($jsonInfo->$campo ?? ""));
    if ($valor == "") {
        error_pedido("Falta rellenar $nombre");
    }
    if (mb_strlen($valor) < $min || mb_strlen($valor) > $max) {
        error_pedido(ucfirst($nombre) . " debe tener entre $min y $max caracteres");
    }
    $datos[$campo] = $valor;
}
if (!preg_match('/^[A-Za-z0-9 -]+$/', $datos["codigo_postal"])) {
    error_pedido("El código postal solo puede tener letras, números, espacios y guiones");
}

// ---------- Validar la forma de pago ----------
$tiposPago = ["tarjeta", "paypal", "transferencia", "contrareembolso"];
$tiposTarjeta = ["visa", "mastercard", "american express"];

$tipo_pago = $jsonInfo->tipo_pago ?? "";
if (!in_array($tipo_pago, $tiposPago, true)) {
    error_pedido("La forma de pago no es válida");
}
$tipo_tarjeta = null;
if ($tipo_pago == "tarjeta") {
    $tipo_tarjeta = $jsonInfo->tipo_tarjeta ?? "";
    if (!in_array($tipo_tarjeta, $tiposTarjeta, true)) {
        error_pedido("El tipo de tarjeta no es válido");
    }
}

// ---------- Comprobar los productos y calcular el total ----------
// El total se calcula con los precios de la base de datos, no se coge el que manda Angular
$total = 0;
$lineas = [];
foreach ($_SESSION["carrito"] as $pc) {
    $producto = R::getRow("select nombre, precio, stock from productos where id = ?", [$pc[0]]);
    if (!$producto) {
        error_pedido("Un producto del carrito ya no existe, revisa tu cesta");
    }
    if ($pc[1] > $producto["stock"]) {
        error_pedido("No hay stock suficiente de «" . $producto["nombre"] . "» (quedan " . $producto["stock"] . ")");
    }
    $total += $producto["precio"] * $pc[1];
    $lineas[] = [$pc[0], $pc[1], $producto["precio"]];
}

// ---------- Guardar ----------
// Todo dentro de una transaccion: si algo falla no se guarda nada a medias
R::begin();
try {
    $pedido = R:: dispense("pedidos");
    $pedido->nombre_completo = $datos["nombre_completo"];
    $pedido->direccion = $datos["direccion"];
    $pedido->codigo_postal = $datos["codigo_postal"];
    $pedido->pais = $datos["pais"];
    $pedido->tipo_pago = $tipo_pago;
    $pedido->tipo_tarjeta = $tipo_tarjeta;
    $pedido->total = $total;
    $id_pedido = R::store($pedido);

    // Lineas del pedido. R::dispense no admite "_" en el nombre de la tabla,
    // por eso se usa una consulta normal
    foreach ($lineas as [$id_producto, $cantidad, $precio]) {
        R::exec(
            "insert into producto_pedido (id_pedido, id_producto, cantidad, precio_unidad) values (?, ?, ?, ?)",
            [$id_pedido, $id_producto, $cantidad, $precio]
        );
        // se descuentan del stock las unidades vendidas
        R::exec("update productos set stock = stock - ? where id = ?", [$cantidad, $id_producto]);
    }
    R::commit();
} catch (Exception $e) {
    R::rollback();
    error_pedido("No se pudo registrar el pedido, inténtalo de nuevo");
}

// El carrito se vacia DESPUES de guardar las lineas (antes se quedaria sin productos)
$_SESSION["carrito"] = array();

echo json_encode("Pedido registrado con el número " . $id_pedido);
