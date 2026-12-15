-- Lineas de cada pedido: que productos y cuantas unidades.
-- precio_unidad guarda el precio en el momento de la compra
-- (si despues cambia el precio del producto, el pedido no cambia).
CREATE TABLE IF NOT EXISTS producto_pedido (
  id INT(11) NOT NULL AUTO_INCREMENT,
  id_pedido INT(11) NOT NULL,
  id_producto INT(11) NOT NULL,
  cantidad INT(11) NOT NULL,
  precio_unidad DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (id),
  KEY idx_producto_pedido_pedido (id_pedido),
  KEY idx_producto_pedido_producto (id_producto),
  CONSTRAINT fk_producto_pedido_pedido FOREIGN KEY (id_pedido)
    REFERENCES pedidos (id) ON DELETE CASCADE,
  CONSTRAINT fk_producto_pedido_producto FOREIGN KEY (id_producto)
    REFERENCES productos (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
