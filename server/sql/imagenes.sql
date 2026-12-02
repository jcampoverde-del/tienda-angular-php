-- Tabla de imagenes de producto (varias por producto).
-- archivo   -> imagen original en server/imagenes/
CREATE TABLE IF NOT EXISTS imagenes (
  id INT(11) NOT NULL AUTO_INCREMENT,
  producto_id INT(11) NOT NULL,
  archivo VARCHAR(255) NOT NULL,
  orden INT(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  KEY idx_imagenes_producto (producto_id),
  CONSTRAINT fk_imagenes_producto FOREIGN KEY (producto_id)
    REFERENCES productos (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
