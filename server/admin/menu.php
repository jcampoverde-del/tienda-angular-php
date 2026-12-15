<?php
// Cabecera comun del panel. Marca como activo el enlace de la pagina actual.
$paginaActual = basename($_SERVER["SCRIPT_NAME"]);
function activo(string $pagina, array $tambien = []): string {
    global $paginaActual;
    return $paginaActual === $pagina || in_array($paginaActual, $tambien, true) ? ' class="activo"' : '';
}
?>
<header class="cabecera">
    <div class="marca"><img class="logo-img" src="logo.svg" alt=""> Jota <b>Train</b> <small>Panel</small></div>
    <nav>
        <a href="index.php"<?= activo("index.php") ?>>Inicio</a>
        <a href="nuevo_producto.php"<?= activo("nuevo_producto.php", ["guardar_producto.php"]) ?>>Nuevo producto</a>
        <a href="gestionar_productos.php"<?= activo("gestionar_productos.php", ["editar_producto.php", "actualizar_producto.php"]) ?>>Gestionar productos</a>
        <a href="gestionar_pedidos.php"<?= activo("gestionar_pedidos.php") ?>>Gestionar pedidos</a>
        <a class="publica" id="enlace-tienda" href="../../index.html">Volver a la tienda</a>
    </nav>
</header>
<script>
    // Si el panel se abre directamente desde Apache (localhost/tienda-angular-php/...)
    // la tienda Angular no esta ahi, sino en el servidor de desarrollo (ng serve).
    // Desde ng serve (puerto 4200) o en el hosting vale el enlace relativo.
    if (location.hostname === "localhost" && location.pathname.startsWith("/tienda-angular-php/")) {
        document.getElementById("enlace-tienda").href = "http://localhost:4200/";
    }
</script>
