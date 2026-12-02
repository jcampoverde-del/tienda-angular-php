<?php
// Listado de pedidos. Si la tabla "pedidos" todavia no existe (el proceso de
// compra aun no esta hecho) se muestra un aviso en lugar de un error.
require "../conexion/conexion.php";

$hayTabla = (bool) R::getCell("show tables like 'pedidos'");
$pedidos = $hayTabla ? R::getAll("select * from pedidos order by id desc") : [];
$columnas = $pedidos ? array_keys($pedidos[0]) : [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar pedidos</title>
    <link rel="stylesheet" href="admin.css">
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
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pedidos as $pedido): ?>
                        <tr>
                            <?php foreach ($columnas as $col): ?>
                                <td><?= htmlspecialchars((string) ($pedido[$col] ?? "")) ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>

</body>
</html>
