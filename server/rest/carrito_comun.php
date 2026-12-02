<?php
// Funciones comunes de los endpoints del carrito.
// El carrito se guarda en sesion como una lista de [idProducto, cantidad]:
//   $_SESSION["carrito"] = [ [5, 2], [7, 1] ]

session_start();
header("Content-Type: application/json; charset=utf-8");

if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = array();
}

// Quitar entradas sin id que pudieran haber quedado de pruebas anteriores
$_SESSION["carrito"] = array_values(array_filter($_SESSION["carrito"], fn($p) => $p[0] !== null));

// Lee el JSON que manda Angular en el cuerpo de la peticion POST
function leer_json(): object
{
    $datos = json_decode(file_get_contents("php://input"));
    return is_object($datos) ? $datos : new stdClass();
}

// Devuelve un id de producto valido (entero >= 1) o false
function leer_id($valor)
{
    return filter_var($valor, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
}

// Posicion del producto dentro del carrito, o -1 si no esta
function posicion_en_carrito(int $id): int
{
    for ($i = 0; $i < count($_SESSION["carrito"]); $i++) {
        if ($_SESSION["carrito"][$i][0] == $id) {
            return $i;
        }
    }
    return -1;
}

// Numero total de unidades (para el contador de la cabecera)
function total_unidades(): int
{
    $total = 0;
    foreach ($_SESSION["carrito"] as $elemento) {
        $total += $elemento[1];
    }
    return $total;
}

// Responde en JSON y termina
function responder(bool $ok, string $mensaje, array $extra = []): void
{
    echo json_encode(array_merge(
        ["ok" => $ok, "mensaje" => $mensaje, "unidades" => total_unidades()],
        $extra
    ));
    exit;
}
