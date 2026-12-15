<?php
require "../conexion/conexion.php";
require "funciones_imagen.php";
require_once "validar_producto.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: nuevo_producto.php");
    exit;
}

// Si el formulario supera post_max_size PHP vacia $_POST y $_FILES
if (empty($_POST) && (int) ($_SERVER["CONTENT_LENGTH"] ?? 0) > 0) {
    $errores = ["imagenes" => "El envío es demasiado grande. Sube menos imágenes o más ligeras."];
    $old = [];
    require "nuevo_producto.php";
    exit;
}

[$datos, $errores] = validar_producto($_POST);

// --- Validar imagenes ---
$subidas = normalizar_subidas($_FILES["imagenes"] ?? []);
$extensiones = [];
// Si no se sube ninguna imagen no es un error: se le pone la imagen por defecto
if (count($subidas) > IMG_MAX_COUNT) {
    $errores["imagenes"] = "Puedes subir como máximo " . IMG_MAX_COUNT . " imágenes.";
} else {
    try {
        foreach ($subidas as $f) $extensiones[] = validar_imagen($f);
    } catch (Exception $e) {
        $errores["imagenes"] = $e->getMessage();
    }
}

if ($errores) {
    $old = $datos;
    require "nuevo_producto.php";
    exit;
}

// --- Guardar producto e imagenes en una transaccion ---
$creados = [];

R::begin();
try {
    $producto = R::dispense("productos");
    $producto->nombre = $datos["nombre"];
    $producto->descripcion = $datos["descripcion"];
    $producto->categoria = $datos["categoria"];
    $producto->marca = $datos["marca"];
    $producto->precio = $datos["precio"];
    $producto->stock = $datos["stock"];
    $producto->peso = $datos["peso"];
    $producto->fecha_creacion = $datos["fecha_sql"];
    $id = R::store($producto);

    foreach ($subidas as $i => $f) {
        $base = $id . "_" . $i . "_" . bin2hex(random_bytes(4));
        $archivo = "$base." . $extensiones[$i];
        if (!move_uploaded_file($f["tmp_name"], IMG_DIR . $archivo)) {
            throw new Exception("No se pudo guardar la imagen en el servidor.");
        }
        $creados[] = IMG_DIR . $archivo;

        R::exec(
            "insert into imagenes (producto_id, archivo, orden) values (?, ?, ?)",
            [$id, $archivo, $i]
        );
    }
    if (count($subidas) === 0) {
        R::exec(
            "insert into imagenes (producto_id, archivo, orden) values (?, ?, 0)",
            [$id, IMG_POR_DEFECTO]
        );
    }
    R::commit();
} catch (Exception $e) {
    R::rollback();
    foreach ($creados as $ruta) @unlink($ruta);
    $errores = ["general" => "No se pudo registrar el producto: " . htmlspecialchars($e->getMessage())];
    $old = $datos;
    require "nuevo_producto.php";
    exit;
}

$nombreRegistrado = $datos["nombre"];
$totalImagenes = count($subidas);
require "registro_ok.php";
