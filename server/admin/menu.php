<?php
// Cabecera comun del panel. Marca como activo el enlace de la pagina actual.
$paginaActual = basename($_SERVER["SCRIPT_NAME"]);
function activo(string $pagina, array $tambien = []): string {
    global $paginaActual;
    return $paginaActual === $pagina || in_array($paginaActual, $tambien, true) ? ' class="activo"' : '';
}
?>
<header class="cabecera">
    <div class="marca">Panel de control · Tienda de gimnasio</div>
    <nav>
        <a href="index.php"<?= activo("index.php") ?>>Inicio</a>
        <a href="nuevo_producto.php"<?= activo("nuevo_producto.php", ["guardar_producto.php"]) ?>>Nuevo producto</a>
        <a href="gestionar_productos.php"<?= activo("gestionar_productos.php", ["editar_producto.php", "actualizar_producto.php"]) ?>>Gestionar productos</a>
        <a href="gestionar_pedidos.php"<?= activo("gestionar_pedidos.php") ?>>Gestionar pedidos</a>
        <!-- <a href="http://localhost:4200">volver a la parte publica</a> -->
        <a class="publica" href="../../index.html">Volver a la tienda</a>
    </nav>
</header>
