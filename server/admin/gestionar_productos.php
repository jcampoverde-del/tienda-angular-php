<?php

require "../conexion/conexion.php";
require_once "funciones_imagen.php";

$mensaje = null;
$tipoMensaje = "ok";

if (isset($_GET["idBorrar"])) {

    $idBorrar = filter_var($_GET["idBorrar"], FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 1]
    ]);
    if ($idBorrar !== false) {
        // Leer los nombres de archivo ANTES de borrar: el ON DELETE CASCADE
        // elimina las filas de "imagenes" junto con el producto.
        $archivos = R::getCol(
            "select archivo from imagenes where producto_id = ?",
            [$idBorrar]
        );

        R::exec("delete from productos where id = ?", [$idBorrar]);

        foreach ($archivos as $archivo) {
            $ruta = IMG_DIR . basename($archivo);
            if (is_file($ruta)) {
                unlink($ruta);
            }
        }
        $mensaje = "Producto eliminado.";
    }
}

if (isset($_GET["editado"])) {
    $mensaje = "Cambios guardados correctamente.";
}
if (($_GET["error"] ?? "") === "noexiste") {
    $mensaje = "El producto que buscas no existe.";
    $tipoMensaje = "error";
}

// --- Buscador: filtra por nombre, descripcion, marca o categoria ---
$busqueda = trim($_GET["q"] ?? "");
$sql = "select p.*, (select archivo from imagenes where producto_id = p.id order by orden limit 1) as imagen
        from productos p";
$parametros = [];
if ($busqueda !== "") {
    $like = "%" . addcslashes($busqueda, "%_\\") . "%";
    $sql .= " where p.nombre like ? or p.descripcion like ? or p.marca like ? or p.categoria like ?";
    $parametros = [$like, $like, $like, $like];
}
$sql .= " order by p.id desc";

// Se carga la lista despues del borrado para que no aparezca el producto eliminado
$productos = R::getAll($sql, $parametros);

require "gestionar_productos_html.php";
