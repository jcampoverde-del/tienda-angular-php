<?php /** @var array $productos */ /** @var string $busqueda */ ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar productos</title>
    <link rel="icon" type="image/svg+xml" href="logo.svg">
    <link rel="stylesheet" href="admin.css?v=<?= filemtime(__DIR__ . "/admin.css") ?>">
</head>
<body>

<?php include "menu.php" ?>

<main class="contenedor">
    <h1>Gestión de los productos de la tienda</h1>

    <?php if ($mensaje): ?>
        <div class="aviso <?= $tipoMensaje ?>"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <form class="buscador" method="GET" action="gestionar_productos.php">
        <input type="search" name="q" value="<?= htmlspecialchars($busqueda) ?>"
               placeholder="Buscar por nombre, descripción, marca o categoría..." autofocus>
        <button type="submit" class="boton">Buscar</button>
        <?php if ($busqueda !== ""): ?>
            <a class="boton secundario" href="gestionar_productos.php">Limpiar</a>
        <?php endif; ?>
    </form>

    <div class="resultado-busqueda">
        <?php if ($busqueda !== ""): ?>
            <?= count($productos) ?> resultado<?= count($productos) === 1 ? "" : "s" ?>
            para «<?= htmlspecialchars($busqueda) ?>»
        <?php else: ?>
            <?= count($productos) ?> producto<?= count($productos) === 1 ? "" : "s" ?> en total
        <?php endif; ?>
    </div>

    <?php if ($productos): ?>
        <div class="listado-admin">
            <?php
            foreach ($productos as $producto) {
                require "gestionar_productos_elemento_html.php";
            }
            ?>
        </div>
    <?php else: ?>
        <div class="vacio">
            <?= $busqueda !== "" ? "No hay productos que coincidan con la búsqueda." : "Todavía no hay productos." ?>
            <br><br>
            <a class="boton" href="nuevo_producto.php">Registrar un producto</a>
        </div>
    <?php endif; ?>
</main>

</body>
</html>
