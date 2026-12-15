<?php
// Utilidades para validar imagenes subidas.

const IMG_DIR       = __DIR__ . "/../imagenes/";
const IMG_MAX_BYTES = 5 * 1024 * 1024;   // 5 MB por imagen
const IMG_MAX_COUNT = 10;                // maximo de imagenes por producto

// Imagen que se pone a un producto que no tiene ninguna.
// La comparten todos esos productos, asi que NUNCA se borra el archivo.
const IMG_POR_DEFECTO = "por-defecto.jpg";

/**
 * Borra del disco el archivo de una imagen (menos la imagen por defecto).
 */
function borrar_archivo_imagen(string $archivo): void
{
    $archivo = basename($archivo);
    if ($archivo === IMG_POR_DEFECTO) return;
    $ruta = IMG_DIR . $archivo;
    if (is_file($ruta)) unlink($ruta);
}

// Formatos aceptados: tipo MIME real => extension con la que se guarda
const IMG_FORMATOS = [
    "image/jpeg" => "jpg",
    "image/png"  => "png",
    "image/gif"  => "gif",
    "image/webp" => "webp",
    "image/bmp"  => "bmp",
    "image/avif" => "avif",
];

/**
 * Convierte $_FILES["campo"] (con name="campo[]") en una lista de archivos
 * e ignora los huecos vacios.
 */
function normalizar_subidas(array $campo): array
{
    $lista = [];
    if (!isset($campo["name"])) return $lista;
    $nombres = (array) $campo["name"];
    foreach ($nombres as $i => $nombre) {
        $error = ((array) $campo["error"])[$i];
        if ($error === UPLOAD_ERR_NO_FILE) continue;
        $lista[] = [
            "name"     => $nombre,
            "tmp_name" => ((array) $campo["tmp_name"])[$i],
            "size"     => ((array) $campo["size"])[$i],
            "error"    => $error,
        ];
    }
    return $lista;
}

/**
 * Valida una imagen subida. Devuelve la extension a usar o lanza un mensaje de error.
 */
function validar_imagen(array $f): string
{
    $nombre = htmlspecialchars($f["name"]);
    if ($f["error"] === UPLOAD_ERR_INI_SIZE || $f["error"] === UPLOAD_ERR_FORM_SIZE) {
        throw new Exception("La imagen \"$nombre\" supera el tamaño permitido.");
    }
    if ($f["error"] !== UPLOAD_ERR_OK || !is_uploaded_file($f["tmp_name"])) {
        throw new Exception("No se pudo subir la imagen \"$nombre\".");
    }
    if ($f["size"] > IMG_MAX_BYTES) {
        throw new Exception("La imagen \"$nombre\" pesa más de " . (IMG_MAX_BYTES / 1024 / 1024) . " MB.");
    }
    // Se comprueba el contenido real del archivo, no la extension que trae el nombre
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f["tmp_name"]);
    if (!isset(IMG_FORMATOS[$mime]) || @getimagesize($f["tmp_name"]) === false) {
        throw new Exception("\"$nombre\" no es un formato de imagen válido (JPG, PNG, GIF, WEBP, BMP o AVIF).");
    }
    return IMG_FORMATOS[$mime];
}
