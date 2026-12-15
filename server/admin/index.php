<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administración</title>
    <link rel="icon" type="image/svg+xml" href="logo.svg">
    <link rel="stylesheet" href="admin.css?v=<?= filemtime(__DIR__ . "/admin.css") ?>">
</head>
<body>
    <?php require "menu.php" ?>

    <main class="contenedor">
        <h1>Bienvenido a la parte de administración</h1>
        <p>Desde aquí puedes dar de alta productos nuevos, editarlos, borrarlos y buscarlos.</p>
        <p>
            <a class="boton" href="nuevo_producto.php">Nuevo producto</a>
            <a class="boton secundario" href="gestionar_productos.php">Gestionar productos</a>
        </p>
    </main>
</body>
</html>
