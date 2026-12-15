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
