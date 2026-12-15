<?php
// Recibe el formulario de edicion y actualiza el producto y sus imagenes.
require "../conexion/conexion.php";
require_once "funciones_imagen.php";
require_once "validar_producto.php";

// El id viene en la URL (action="actualizar_producto.php?idProducto=X") para no
// perderlo si el envio es tan grande que PHP vacia $_POST.
$idProducto = filter_var($_GET["idProducto"] ?? "", FILTER_VALIDATE_INT, [
    "options" => ["min_range" => 1]
]);
if ($idProducto === false || !R::getCell("select id from productos where id = ?", [$idProducto])) {
    header("Location: gestionar_productos.php?error=noexiste");
    exit;
}
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: editar_producto.php?idProducto=$idProducto");
    exit;
}

// Si el formulario supera post_max_size PHP vacia $_POST y $_FILES
if (empty($_POST) && (int) ($_SERVER["CONTENT_LENGTH"] ?? 0) > 0) {
    $errores = ["general" => "El envío es demasiado grande. Sube menos imágenes o más ligeras."];
    require "editar_producto.php";
    exit;
}

[$datos, $errores] = validar_producto($_POST);

// --- Imagenes: las que se quitan, las que quedan y las nuevas ---
$actuales = R::getAll(
    "select id, archivo from imagenes where producto_id = ? order by orden, id",
    [$idProducto]
);
$marcadasBorrar = array_map("intval", (array) ($_POST["borrar_imagenes"] ?? []));
$quedan = [];
$aBorrar = [];
foreach ($actuales as $img) {
    if (in_array((int) $img["id"], $marcadasBorrar, true)) {
        $aBorrar[] = $img;
    } else {
        $quedan[] = $img;
    }
}

$subidas = normalizar_subidas($_FILES["imagenes"] ?? []);

// Si se suben fotos de verdad, la imagen por defecto sobra y se quita sola
if (count($subidas) > 0) {
    foreach ($quedan as $i => $img) {
        if ($img["archivo"] === IMG_POR_DEFECTO) {
            $aBorrar[] = $img;
            unset($quedan[$i]);
        }
    }
    $quedan = array_values($quedan);
}

$extensiones = [];
$total = count($quedan) + count($subidas);
if ($total > IMG_MAX_COUNT) {
    $errores["imagenes"] = "Puede haber como máximo " . IMG_MAX_COUNT . " imágenes en total (serían $total).";
} else {
    try {
        foreach ($subidas as $f) $extensiones[] = validar_imagen($f);
    } catch (Exception $e) {
        $errores["imagenes"] = $e->getMessage();
    }
}

if ($errores) {
    $old = $datos;
    require "editar_producto.php";
    exit;
}

// --- Guardar cambios en una transaccion ---
$creados = [];

R::begin();
try {
    R::exec(
        "update productos set nombre = ?, descripcion = ?, categoria = ?, marca = ?,
                precio = ?, stock = ?, peso = ?, fecha_creacion = ?
         where id = ?",
        [
            $datos["nombre"], $datos["descripcion"], $datos["categoria"], $datos["marca"],
            $datos["precio"], $datos["stock"], $datos["peso"], $datos["fecha_sql"],
            $idProducto,
        ]
    );

    foreach ($aBorrar as $img) {
        R::exec("delete from imagenes where id = ? and producto_id = ?", [$img["id"], $idProducto]);
    }

    // Se renumera el orden: primero las que quedan y despues las nuevas
    $orden = 0;
    foreach ($quedan as $img) {
        R::exec("update imagenes set orden = ? where id = ?", [$orden++, $img["id"]]);
    }
    foreach ($subidas as $i => $f) {
        $archivo = $idProducto . "_" . $orden . "_" . bin2hex(random_bytes(4)) . "." . $extensiones[$i];
        if (!move_uploaded_file($f["tmp_name"], IMG_DIR . $archivo)) {
            throw new Exception("No se pudo guardar la imagen en el servidor.");
        }
        $creados[] = IMG_DIR . $archivo;
        R::exec(
            "insert into imagenes (producto_id, archivo, orden) values (?, ?, ?)",
            [$idProducto, $archivo, $orden++]
        );
    }
    // Si se han quitado todas las imagenes, vuelve a tener la imagen por defecto
    if ($total === 0) {
        R::exec(
            "insert into imagenes (producto_id, archivo, orden) values (?, ?, 0)",
            [$idProducto, IMG_POR_DEFECTO]
        );
    }
    R::commit();
} catch (Exception $e) {
    R::rollback();
    foreach ($creados as $ruta) @unlink($ruta);
    $errores = ["general" => "No se pudo actualizar el producto: " . htmlspecialchars($e->getMessage())];
    $old = $datos;
    require "editar_producto.php";
    exit;
}

// Los archivos se borran solo cuando la base de datos ya esta actualizada
foreach ($aBorrar as $img) {
    borrar_archivo_imagen($img["archivo"]);
}

header("Location: gestionar_productos.php?editado=$idProducto");
exit;
