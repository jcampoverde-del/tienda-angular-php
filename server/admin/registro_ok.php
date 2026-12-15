<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Producto registrado</title>
    <link rel="icon" type="image/svg+xml" href="logo.svg">
    <link rel="stylesheet" href="admin.css?v=<?= filemtime(__DIR__ . "/admin.css") ?>">
</head>
<body>

<?php require "menu.php" ?>
<main class="contenedor">
    <div class="aviso ok">
        Producto <strong><?= htmlspecialchars($nombreRegistrado ?? "") ?></strong> correctamente registrado
        <?php if (isset($totalImagenes)): ?>
            con <?= $totalImagenes ?> imagen<?= $totalImagenes === 1 ? "" : "es" ?>.
        <?php endif; ?>
    </div>
    <a class="boton" href="nuevo_producto.php">Registrar otro producto</a>
    <a class="boton secundario" href="gestionar_productos.php">Ver productos</a>
</main>

</body>
</html>
