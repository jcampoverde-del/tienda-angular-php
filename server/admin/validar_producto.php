<?php
// Validacion en servidor de los campos del producto.
// Devuelve [datosLimpios, errores] donde errores es campo => mensaje.

// Categorias (secciones de la tienda) que se pueden elegir en el desplegable
const CATEGORIAS = ["Accesorios", "Alimentacion", "Calzado", "Equipamiento", "Ropa", "Suplementos"];

function validar_producto(array $in): array
{
    $errores = [];
    $d = [];

    $texto = function (string $campo, string $etiqueta, int $max, bool $obligatorio) use ($in, &$d, &$errores) {
        $v = trim($in[$campo] ?? "");
        $d[$campo] = $v;
        if ($obligatorio && $v === "") {
            $errores[$campo] = "Este campo es obligatorio.";
        } elseif (mb_strlen($v) > $max) {
            $errores[$campo] = "$etiqueta no puede tener más de $max caracteres.";
        }
    };
    $texto("nombre", "El nombre", 100, true);
    $texto("descripcion", "La descripción", 2000, false);
    $texto("categoria", "La categoría", 50, true);
    if (!isset($errores["categoria"]) && !in_array($d["categoria"], CATEGORIAS, true)) {
        $errores["categoria"] = "Elige una categoría de la lista.";
    }
    $texto("marca", "La marca", 50, true);

    if (!isset($errores["nombre"]) && $d["nombre"] !== "" && mb_strlen($d["nombre"]) < 3) {
        $errores["nombre"] = "El nombre debe tener al menos 3 caracteres.";
    }

    $numero = function (string $campo, string $etiqueta, float $min, float $max, bool $entero) use ($in, &$d, &$errores) {
        $v = trim(str_replace(",", ".", $in[$campo] ?? ""));
        $d[$campo] = $v;
        if ($v === "") {
            $errores[$campo] = "Este campo es obligatorio.";
            return;
        }
        $patron = $entero ? '/^\d+$/' : '/^\d+(\.\d{1,2})?$/';
        if (!preg_match($patron, $v)) {
            $errores[$campo] = $entero
                ? "$etiqueta debe ser un número entero."
                : "$etiqueta debe ser un número con hasta 2 decimales.";
            return;
        }
        if ($v < $min || $v > $max) {
            $errores[$campo] = "$etiqueta debe estar entre $min y $max.";
        }
    };
    $numero("precio", "El precio", 0.01, 99999999.99, false);
    $numero("stock", "El stock", 0, 1000000, true);
    $numero("peso", "El peso", 0.01, 999999.99, false);

    // Fecha opcional: si viene vacia se usa la fecha actual
    $fecha = trim($in["fecha_creacion"] ?? "");
    $d["fecha_creacion"] = $fecha;
    if ($fecha === "") {
        $d["fecha_sql"] = date("Y-m-d H:i:s");
    } else {
        $dt = DateTime::createFromFormat("Y-m-d\TH:i:s", $fecha) ?: DateTime::createFromFormat("Y-m-d\TH:i", $fecha);
        if (!$dt) {
            $errores["fecha_creacion"] = "La fecha no es válida.";
        } elseif ($dt > new DateTime("+1 minute")) {
            $errores["fecha_creacion"] = "La fecha no puede ser futura.";
        } else {
            $d["fecha_sql"] = $dt->format("Y-m-d H:i:s");
        }
    }

    return [$d, $errores];
}
