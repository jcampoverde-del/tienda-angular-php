-- Pone al dia la base de datos del hosting. Importar en phpMyAdmin. Se puede ejecutar mas de una vez.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `pedidos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_completo` varchar(150) NOT NULL,
  `direccion` varchar(255) NOT NULL,
  `codigo_postal` varchar(15) NOT NULL,
  `pais` varchar(100) NOT NULL,
  `tipo_pago` varchar(50) NOT NULL,
  `tipo_tarjeta` varchar(50) DEFAULT NULL,
  `fecha_pedido` datetime DEFAULT current_timestamp(),
  `total` decimal(10,2) NOT NULL,
  `estado` enum('pendiente','pagado','enviado','entregado','cancelado','reembolsado') DEFAULT 'pendiente',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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

-- Descripciones de los productos que se muestran en "Ver detalles".
-- Ejecutar en phpMyAdmin (local y hosting) sobre la base de datos de la tienda.
SET NAMES utf8mb4;

UPDATE productos SET descripcion = 'Proteína de suero de leche con un sabor intenso a chocolate. Se disuelve fácilmente en agua o leche y es ideal después de entrenar para ayudar a la recuperación muscular. Envase de 2 kg.' WHERE id = 1;
UPDATE productos SET descripcion = 'Proteína de suero de leche sabor vainilla, suave y fácil de mezclar. Perfecta para batidos después del entrenamiento o para completar el desayuno. Envase de 2 kg.' WHERE id = 2;
UPDATE productos SET descripcion = 'Creatina monohidrato en polvo, sin sabor, que puedes mezclar con cualquier bebida. Uno de los suplementos más estudiados para mejorar la fuerza en entrenamientos intensos y de corta duración.' WHERE id = 3;
UPDATE productos SET descripcion = 'Aminoácidos ramificados (leucina, isoleucina y valina) en proporción 2:1:1. Pensados para tomar durante o después del entrenamiento y reducir la fatiga muscular.' WHERE id = 4;
UPDATE productos SET descripcion = 'Suplemento pre-entreno en polvo para tomar unos 20-30 minutos antes de entrenar. Te ayuda a llegar con más energía y concentración a las sesiones más exigentes. Contiene cafeína.' WHERE id = 5;
UPDATE productos SET descripcion = 'Barrita rica en proteínas con cobertura de chocolate. Un tentempié práctico para llevar en la mochila del gimnasio y tomar entre horas o después de entrenar.' WHERE id = 6;
UPDATE productos SET descripcion = 'Botella reutilizable de 1 litro, sin BPA y con tapón antigoteo. Ligera y resistente, cabe en la mayoría de portabotellas y bolsas de deporte.' WHERE id = 7;
UPDATE productos SET descripcion = 'Guantes de entrenamiento con palma acolchada y antideslizante. Protegen las manos de durezas y mejoran el agarre en barras y mancuernas. Cierre de velcro ajustable.' WHERE id = 8;
UPDATE productos SET descripcion = 'Cinturón de soporte lumbar para levantamientos pesados como sentadillas y peso muerto. Ayuda a mantener la espalda estable y la postura correcta. Cierre de hebilla regulable.' WHERE id = 9;
UPDATE productos SET descripcion = 'Esterilla acolchada y antideslizante para yoga, pilates, estiramientos y ejercicios en el suelo. Fácil de enrollar y transportar gracias a su peso ligero.' WHERE id = 10;
UPDATE productos SET descripcion = 'Par de mancuernas de hierro de 5 kg cada una, con agarre moleteado para que no resbalen. Perfectas para empezar a entrenar en casa o para ejercicios de hombro y brazo.' WHERE id = 11;
UPDATE productos SET descripcion = 'Par de mancuernas de hierro de 10 kg cada una. Agarre moleteado y forma compacta, ideales para press, remos y zancadas con carga.' WHERE id = 12;
UPDATE productos SET descripcion = 'Par de mancuernas profesionales de 15 kg cada una, con recubrimiento que protege el suelo y reduce el ruido. Para entrenamientos de fuerza de nivel intermedio y avanzado.' WHERE id = 13;
UPDATE productos SET descripcion = 'Barra olímpica de acero de 20 kg y 2,20 m de largo, compatible con discos de 50 mm. Mangas giratorias para movimientos de halterofilia, sentadilla, press de banca y peso muerto.' WHERE id = 14;
UPDATE productos SET descripcion = 'Disco de hierro de 5 kg para barras y mancuernas de carga. Ideal para ir aumentando el peso de forma progresiva en tus entrenamientos.' WHERE id = 15;
UPDATE productos SET descripcion = 'Disco de hierro de 10 kg para barras y mancuernas de carga. Acabado resistente pensado para un uso diario en casa o en el gimnasio.' WHERE id = 16;
UPDATE productos SET descripcion = 'Banco de musculación con respaldo regulable en varias posiciones: plano, inclinado y declinado. Estructura de acero estable para press con mancuernas y ejercicios de core.' WHERE id = 17;
UPDATE productos SET descripcion = 'Cuerda para saltar con longitud ajustable y mangos ergonómicos. Un ejercicio de cardio muy completo para calentar, quemar calorías y mejorar la coordinación.' WHERE id = 18;
UPDATE productos SET descripcion = 'Camiseta deportiva de hombre en tejido transpirable que expulsa el sudor y se seca rápido. Corte cómodo que permite moverse con libertad en cualquier entrenamiento.' WHERE id = 19;
UPDATE productos SET descripcion = 'Camiseta deportiva de mujer ligera y transpirable, con tejido de secado rápido. Ideal para el gimnasio, correr o clases dirigidas.' WHERE id = 20;
UPDATE productos SET descripcion = 'Pantalón deportivo cómodo con cintura elástica y cordón ajustable. Tejido flexible que acompaña el movimiento, con bolsillos laterales.' WHERE id = 21;
UPDATE productos SET descripcion = 'Mallas elásticas de talle alto que se ajustan al cuerpo sin apretar. Tejido opaco y transpirable, perfecto para sentadillas, running o yoga.' WHERE id = 22;
UPDATE productos SET descripcion = 'Zapatillas para entrenamiento funcional con suela estable y buena amortiguación. Dan apoyo en ejercicios de fuerza y comodidad en saltos y desplazamientos.' WHERE id = 23;
UPDATE productos SET descripcion = 'Rodilleras de compresión de neopreno que dan calor y estabilidad a la articulación. Recomendadas para sentadillas pesadas y entrenamientos de alta intensidad.' WHERE id = 24;
UPDATE productos SET descripcion = 'Muñequeras de soporte con cierre de velcro que estabilizan la muñeca en press de banca, press militar y otros levantamientos. Ajuste regulable a cada usuario.' WHERE id = 25;
UPDATE productos SET descripcion = 'Pesa rusa de hierro de 12 kg con asa ancha para agarrar con una o dos manos. Muy versátil para swings, sentadilla goblet y entrenamientos de cuerpo completo.' WHERE id = 26;
UPDATE productos SET descripcion = 'Pesa rusa de hierro de 16 kg con base plana y asa amplia. Para progresar en swings, cargadas y ejercicios funcionales de fuerza y resistencia.' WHERE id = 27;

-- Pesas y Equipamiento pasan a ser una sola seccion
UPDATE productos SET categoria = 'Equipamiento' WHERE categoria = 'Pesas';

-- Imagenes de los productos (solo si el producto existe y aun no tiene ninguna)
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '1_0_8c4320ec.jpg', 0 FROM productos WHERE id = 1 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 1);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '2_0_8f4e084c.jpg', 0 FROM productos WHERE id = 2 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 2);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '3_0_a495fda5.jpg', 0 FROM productos WHERE id = 3 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 3);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '4_0_87451e82.jpg', 0 FROM productos WHERE id = 4 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 4);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '5_0_57923b00.jpg', 0 FROM productos WHERE id = 5 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 5);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '6_0_cc7ea70b.jpg', 0 FROM productos WHERE id = 6 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 6);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '7_0_e2ac51c7.jpg', 0 FROM productos WHERE id = 7 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 7);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '8_0_e7dd0e91.jpg', 0 FROM productos WHERE id = 8 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 8);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '9_0_ec0282fc.jpg', 0 FROM productos WHERE id = 9 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 9);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '10_0_bf7d256f.jpg', 0 FROM productos WHERE id = 10 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 10);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '11_0_742280c5.jpg', 0 FROM productos WHERE id = 11 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 11);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '12_0_2cf60530.jpg', 0 FROM productos WHERE id = 12 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 12);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '13_0_9d46ca74.jpg', 0 FROM productos WHERE id = 13 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 13);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '14_0_84907921.jpg', 0 FROM productos WHERE id = 14 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 14);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '15_0_bd0f2290.jpg', 0 FROM productos WHERE id = 15 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 15);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '16_0_09236255.jpg', 0 FROM productos WHERE id = 16 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 16);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '17_0_f74e8a1a.jpg', 0 FROM productos WHERE id = 17 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 17);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '18_0_ccd0df30.jpg', 0 FROM productos WHERE id = 18 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 18);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '19_0_5927f930.jpg', 0 FROM productos WHERE id = 19 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 19);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '20_0_b8b996a6.jpg', 0 FROM productos WHERE id = 20 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 20);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '21_0_77e8b676.jpg', 0 FROM productos WHERE id = 21 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 21);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '22_0_0ee81c47.jpg', 0 FROM productos WHERE id = 22 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 22);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '23_0_1b3492e0.jpg', 0 FROM productos WHERE id = 23 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 23);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '24_0_3fcc6b99.jpg', 0 FROM productos WHERE id = 24 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 24);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '25_0_e00495ce.jpg', 0 FROM productos WHERE id = 25 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 25);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '26_0_a4b397fe.jpg', 0 FROM productos WHERE id = 26 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 26);
INSERT INTO imagenes (producto_id, archivo, orden) SELECT id, '27_0_282add45.jpg', 0 FROM productos WHERE id = 27 AND NOT EXISTS (SELECT 1 FROM (SELECT producto_id FROM imagenes) x WHERE x.producto_id = 27);
