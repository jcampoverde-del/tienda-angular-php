<?php
require "../conexion/conexion.php";

$hayTabla = (bool) R::getCell("show tables like 'pedidos'");
$pedidos = $hayTabla ? R::getAll("select * from pedidos order by id desc") : [];
$columnas = $pedidos ? array_keys($pedidos[0]) : [];

// Productos de cada pedido (tabla producto_pedido), agrupados por id de pedido:
// $lineas[id_pedido] = [ [nombre, imagen, cantidad, precio_unidad], ... ]
$lineas = [];
$hayLineas = (bool) R::getCell("show tables like 'producto_pedido'");
if ($pedidos && $hayLineas) {
    $filas = R::getAll(
        "select pp.id_pedido, pp.cantidad, pp.precio_unidad, p.nombre,
                (select archivo from imagenes where producto_id = p.id order by orden limit 1) as imagen
         from producto_pedido pp
         left join productos p on p.id = pp.id_producto
         order by pp.id"
    );
    foreach ($filas as $fila) {
        $lineas[$fila["id_pedido"]][] = $fila;
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar pedidos</title>
    <link rel="icon" type="image/svg+xml" href="logo.svg">
    <link rel="stylesheet" href="admin.css?v=<?= filemtime(__DIR__ . "/admin.css") ?>">
</head>

<body>

    <?php require "menu.php" ?>

    <main class="contenedor">
        <h1>Gestión de pedidos</h1>

        <?php if (!$hayTabla || !$pedidos): ?>
            <div class="vacio">
                Todavía no hay pedidos.<br>
                Aparecerán aquí cuando los clientes finalicen una compra desde la tienda.
            </div>
        <?php else: ?>
            <div class="resultado-busqueda"><?= count($pedidos) ?> pedido<?= count($pedidos) === 1 ? "" : "s" ?></div>
            <div class="tabla-contenedor">
                <table class="tabla">
                    <thead>
                        <tr>
                            <?php foreach ($columnas as $col): ?>
                                <th><?= htmlspecialchars(str_replace("_", " ", $col)) ?></th>
                            <?php endforeach; ?>
                            <th>Productos</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pedidos as $pedido):
                            $productosPedido = $lineas[$pedido["id"]] ?? [];
                            $unidades = array_sum(array_column($productosPedido, "cantidad"));
                        ?>
                            <tr>
                                <?php foreach ($columnas as $col): ?>
                                    <td><?= htmlspecialchars((string) ($pedido[$col] ?? "")) ?></td>
                                <?php endforeach; ?>
                                <td>
                                    <?php if ($productosPedido): ?>
                                        <button type="button" class="boton secundario desplegar" data-pedido="<?= (int) $pedido["id"] ?>"
                                                aria-expanded="false">
                                            Ver (<?= $unidades ?>) <span class="flecha">▾</span>
                                        </button>
                                    <?php else: ?>
                                        <span class="sin-productos">Sin productos</span>
                                    <?php endif; ?>
                                </td>
                            </tr>

                            <?php if ($productosPedido): ?>
                                <!-- Fila oculta con los productos del pedido: se muestra con el boton -->
                                <tr class="productos-pedido" id="productos-<?= (int) $pedido["id"] ?>" hidden>
                                    <td colspan="<?= count($columnas) + 1 ?>">
                                        <table class="tabla-lineas">
                                            <thead>
                                                <tr><th></th><th>Producto</th><th>Cantidad</th><th>Precio unidad</th><th>Subtotal</th></tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($productosPedido as $l): ?>
                                                    <tr>
                                                        <td class="mini-foto">
                                                            <?php if ($l["imagen"]): ?>
                                                                <img src="../imagenes/<?= htmlspecialchars($l["imagen"]) ?>" alt="">
                                                            <?php endif; ?>
                                                        </td>
                                                        <td><?= htmlspecialchars($l["nombre"] ?? "Producto eliminado") ?></td>
                                                        <td><?= (int) $l["cantidad"] ?></td>
                                                        <td><?= number_format((float) $l["precio_unidad"], 2, ",", ".") ?> €</td>
                                                        <td><?= number_format($l["cantidad"] * $l["precio_unidad"], 2, ",", ".") ?> €</td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </main>

    <script>
        // Boton "Ver": muestra u oculta la fila con los productos de ese pedido
        document.querySelectorAll(".desplegar").forEach(boton => {
            boton.addEventListener("click", () => {
                const fila = document.getElementById("productos-" + boton.dataset.pedido);
                fila.hidden = !fila.hidden;
                boton.setAttribute("aria-expanded", !fila.hidden);
                boton.classList.toggle("abierto", !fila.hidden);
            });
        });
    </script>

</body>

</html>