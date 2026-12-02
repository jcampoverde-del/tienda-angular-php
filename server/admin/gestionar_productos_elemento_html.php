<?php
/** @var array $producto */ /** @var string $busqueda */
$e = fn($valor) => htmlspecialchars((string) ($valor ?? ""));
$enlaceBorrar = "?idBorrar=" . $producto["id"] . ($busqueda !== "" ? "&q=" . urlencode($busqueda) : "");
?>
<article class="producto-admin">
    <div class="foto">
        <?php if ($producto["imagen"]) { ?>
            <img src="../imagenes/<?= $e($producto["imagen"]) ?>" alt="<?= $e($producto["nombre"]) ?>">
        <?php } else { ?>
            Sin imagen
        <?php } ?>
    </div>
    <h3><?= $e($producto["nombre"]) ?></h3>
    <div class="meta"><?= $e($producto["marca"]) ?> · <?= $e($producto["categoria"]) ?></div>
    <div class="descripcion"><?= $e($producto["descripcion"]) ?></div>
    <div class="cifras">
        <span class="precio"><?= number_format((float) $producto["precio"], 2, ",", ".") ?> €</span>
        <span>Stock: <?= $e($producto["stock"]) ?></span>
    </div>
    <div class="acciones">
        <a class="boton secundario" href="editar_producto.php?idProducto=<?= $producto["id"] ?>">Editar</a>
        <a class="boton peligro" onclick="return confirm('¿Seguro que quieres borrar «<?= $e(addslashes($producto["nombre"])) ?>»?')"
           href="<?= $e($enlaceBorrar) ?>">Borrar</a>
    </div>
</article>
