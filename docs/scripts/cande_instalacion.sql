SET NAMES utf8mb4;
CREATE TABLE
    `usuario` (
        `usercod` bigint(10) NOT NULL AUTO_INCREMENT,
        `useremail` varchar(80) DEFAULT NULL,
        `username` varchar(80) DEFAULT NULL,
        `userpswd` varchar(128) DEFAULT NULL,
        `userfching` datetime DEFAULT NULL,
        `userpswdest` char(3) DEFAULT NULL,
        `userpswdexp` datetime DEFAULT NULL,
        `userest` char(3) DEFAULT NULL,
        `useractcod` varchar(128) DEFAULT NULL,
        `userpswdchg` varchar(128) DEFAULT NULL,
        `usertipo` char(3) DEFAULT NULL,
        PRIMARY KEY (`usercod`),
        UNIQUE KEY `useremail_UNIQUE` (`useremail`),
        KEY `usertipo` (
            `usertipo`,
            `useremail`,
            `usercod`,
            `userest`
        )
    ) ENGINE = InnoDB AUTO_INCREMENT = 1 DEFAULT CHARSET = utf8mb4;

CREATE TABLE
    `roles` (
        `rolescod` varchar(128) NOT NULL,
        `rolesdsc` varchar(45) DEFAULT NULL,
        `rolesest` char(3) DEFAULT NULL,
        PRIMARY KEY (`rolescod`)
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE
    `roles_usuarios` (
        `usercod` bigint(10) NOT NULL,
        `rolescod` varchar(128) NOT NULL,
        `roleuserest` char(3) DEFAULT NULL,
        `roleuserfch` datetime DEFAULT NULL,
        `roleuserexp` datetime DEFAULT NULL,
        PRIMARY KEY (`usercod`, `rolescod`),
        KEY `rol_usuario_key_idx` (`rolescod`),
        CONSTRAINT `rol_usuario_key` FOREIGN KEY (`rolescod`) REFERENCES `roles` (`rolescod`) ON DELETE NO ACTION ON UPDATE NO ACTION,
        CONSTRAINT `usuario_rol_key` FOREIGN KEY (`usercod`) REFERENCES `usuario` (`usercod`) ON DELETE NO ACTION ON UPDATE NO ACTION
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE
    `funciones` (
        `fncod` varchar(255) NOT NULL,
        `fndsc` varchar(255) DEFAULT NULL,
        `fnest` char(3) DEFAULT NULL,
        `fntyp` char(3) DEFAULT NULL,
        PRIMARY KEY (`fncod`)
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE
    `funciones_roles` (
        `rolescod` varchar(128) NOT NULL,
        `fncod` varchar(255) NOT NULL,
        `fnrolest` char(3) DEFAULT NULL,
        `fnexp` datetime DEFAULT NULL,
        PRIMARY KEY (`rolescod`, `fncod`),
        KEY `rol_funcion_key_idx` (`fncod`),
        CONSTRAINT `funcion_rol_key` FOREIGN KEY (`rolescod`) REFERENCES `roles` (`rolescod`) ON DELETE NO ACTION ON UPDATE NO ACTION,
        CONSTRAINT `rol_funcion_key` FOREIGN KEY (`fncod`) REFERENCES `funciones` (`fncod`) ON DELETE NO ACTION ON UPDATE NO ACTION
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE
    `bitacora` (
        `bitacoracod` int(11) NOT NULL AUTO_INCREMENT,
        `bitacorafch` datetime DEFAULT NULL,
        `bitprograma` varchar(255) DEFAULT NULL,
        `bitdescripcion` varchar(255) DEFAULT NULL,
        `bitobservacion` mediumtext,
        `bitTipo` char(3) DEFAULT NULL,
        `bitusuario` bigint(18) DEFAULT NULL,
        PRIMARY KEY (`bitacoracod`)
    ) ENGINE = InnoDB AUTO_INCREMENT = 10 DEFAULT CHARSET = utf8mb4;

CREATE TABLE
    `categories` (
        `catId` int(11) NOT NULL AUTO_INCREMENT,
        `catName` varchar(80) NOT NULL,
        `catDsc` varchar(255) DEFAULT NULL,
        `catStatus` char(3) NOT NULL DEFAULT 'ACT',
        PRIMARY KEY (`catId`)
    ) ENGINE = InnoDB AUTO_INCREMENT = 1 DEFAULT CHARSET = utf8mb4;

CREATE TABLE
    `products` (
        `productId` int(11) NOT NULL AUTO_INCREMENT,
        `catId` int(11) NOT NULL,
        `productName` varchar(255) NOT NULL,
        `productDsc` text NOT NULL,
        `productPrice` decimal(10, 2) NOT NULL,
        `productImg` mediumblob,
        `productImgType` varchar(30) DEFAULT NULL,
        `productStock` int(11) NOT NULL DEFAULT 0,
        `productStatus` char(3) NOT NULL,
        PRIMARY KEY (`productId`),
        KEY `products_cat_idx` (`catId`),
        CONSTRAINT `products_cat_key` FOREIGN KEY (`catId`) REFERENCES `categories` (`catId`) ON DELETE NO ACTION ON UPDATE NO ACTION
    ) ENGINE = InnoDB AUTO_INCREMENT = 1 DEFAULT CHARSET = utf8mb4;

CREATE TABLE
    `carretilla` (
        `usercod` BIGINT(10) NOT NULL,
        `productId` int(11) NOT NULL,
        `crrctd` INT(5) NOT NULL,
        `crrprc` DECIMAL(12, 2) NOT NULL,
        `crrfching` DATETIME NOT NULL,
        PRIMARY KEY (`usercod`, `productId`),
        INDEX `productId_idx` (`productId` ASC),
        CONSTRAINT `carretilla_user_key` FOREIGN KEY (`usercod`) REFERENCES `usuario` (`usercod`) ON DELETE NO ACTION ON UPDATE NO ACTION,
        CONSTRAINT `carretilla_prd_key` FOREIGN KEY (`productId`) REFERENCES `products` (`productId`) ON DELETE NO ACTION ON UPDATE NO ACTION
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE
    `carretillaanon` (
        `anoncod` varchar(128) NOT NULL,
        `productId` int(11) NOT NULL,
        `crrctd` int(5) NOT NULL,
        `crrprc` decimal(12, 2) NOT NULL,
        `crrfching` datetime NOT NULL,
        PRIMARY KEY (`anoncod`, `productId`),
        KEY `productId_idx` (`productId`),
        CONSTRAINT `carretillaanon_prd_key` FOREIGN KEY (`productId`) REFERENCES `products` (`productId`) ON DELETE NO ACTION ON UPDATE NO ACTION
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE
    `transactions` (
        `trnId` bigint(18) NOT NULL AUTO_INCREMENT,
        `usercod` bigint(10) NOT NULL,
        `trnDate` datetime NOT NULL,
        `trnStatus` char(3) NOT NULL DEFAULT 'PND',
        `trnGateway` varchar(20) NOT NULL,
        `trnOrderId` varchar(64) NOT NULL,
        `trnCaptureId` varchar(64) DEFAULT NULL,
        `trnTotal` decimal(12, 2) NOT NULL,
        `trnCurrency` char(3) NOT NULL DEFAULT 'HNL',
        `trnTotalUsd` decimal(12, 2) NOT NULL,
        `trnRate` decimal(10, 4) NOT NULL,
        `trnPayer` varchar(128) DEFAULT NULL,
        `trnPaidAt` datetime DEFAULT NULL,
        `trnResponse` mediumtext,
        PRIMARY KEY (`trnId`),
        UNIQUE KEY `trnOrderId_UNIQUE` (`trnOrderId`),
        KEY `trn_usuario_idx` (`usercod`, `trnDate`),
        CONSTRAINT `trn_usuario_key` FOREIGN KEY (`usercod`) REFERENCES `usuario` (`usercod`) ON DELETE NO ACTION ON UPDATE NO ACTION
    ) ENGINE = InnoDB AUTO_INCREMENT = 1000 DEFAULT CHARSET = utf8mb4;

CREATE TABLE
    `trn_items` (
        `trnId` bigint(18) NOT NULL,
        `productId` int(11) NOT NULL,
        `itemName` varchar(255) NOT NULL,
        `itemQty` int(5) NOT NULL,
        `itemPrice` decimal(12, 2) NOT NULL,
        `itemPriceUsd` decimal(12, 2) NOT NULL,
        PRIMARY KEY (`trnId`, `productId`),
        KEY `items_product_idx` (`productId`),
        CONSTRAINT `items_trn_key` FOREIGN KEY (`trnId`) REFERENCES `transactions` (`trnId`) ON DELETE NO ACTION ON UPDATE NO ACTION,
        CONSTRAINT `items_product_key` FOREIGN KEY (`productId`) REFERENCES `products` (`productId`) ON DELETE NO ACTION ON UPDATE NO ACTION
    ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

INSERT INTO `roles` (`rolescod`, `rolesdsc`, `rolesest`) VALUES
('ADMIN', 'Administrador de la tienda', 'ACT'),
('CLIENTE', 'Cliente registrado', 'ACT');

INSERT INTO `funciones` (`fncod`, `fndsc`, `fnest`, `fntyp`) VALUES
('Controllers\\Checkout\\Checkout', 'Confirmar compra y enviar a la pasarela', 'ACT', 'CTR'),
('Controllers\\Checkout\\Accept', 'Retorno de pago aprobado', 'ACT', 'CTR'),
('Controllers\\Checkout\\Cancel', 'Retorno de pago cancelado', 'ACT', 'CTR'),
('Controllers\\Transacciones\\MisCompras', 'Histórico de compras del usuario', 'ACT', 'CTR'),
('Controllers\\Transacciones\\Detalle', 'Detalle de una transacción', 'ACT', 'CTR'),
('Controllers\\Mnt\\Products\\ProductList', 'Trabajar con productos', 'ACT', 'CTR'),
('Controllers\\Mnt\\Products\\ProductForm', 'Formulario de productos', 'ACT', 'CTR'),
('Controllers\\Mnt\\Products\\INS', 'Crear productos', 'ACT', 'FNC'),
('Controllers\\Mnt\\Products\\DSP', 'Ver productos', 'ACT', 'FNC'),
('Controllers\\Mnt\\Products\\UPD', 'Actualizar productos', 'ACT', 'FNC'),
('Controllers\\Mnt\\Products\\DEL', 'Eliminar productos', 'ACT', 'FNC'),
('Menu_MisCompras', 'Menú Mis Compras', 'ACT', 'MNU'),
('Menu_Mnt_Producto_List', 'Menú Productos', 'ACT', 'MNU');

INSERT INTO `funciones_roles` (`rolescod`, `fncod`, `fnrolest`, `fnexp`) VALUES
('CLIENTE', 'Controllers\\Checkout\\Checkout', 'ACT', '2030-12-31 23:59:59'),
('CLIENTE', 'Controllers\\Checkout\\Accept', 'ACT', '2030-12-31 23:59:59'),
('CLIENTE', 'Controllers\\Checkout\\Cancel', 'ACT', '2030-12-31 23:59:59'),
('CLIENTE', 'Controllers\\Transacciones\\MisCompras', 'ACT', '2030-12-31 23:59:59'),
('CLIENTE', 'Controllers\\Transacciones\\Detalle', 'ACT', '2030-12-31 23:59:59'),
('CLIENTE', 'Menu_MisCompras', 'ACT', '2030-12-31 23:59:59');

INSERT INTO `funciones_roles` (`rolescod`, `fncod`, `fnrolest`, `fnexp`)
SELECT 'ADMIN', `fncod`, 'ACT', '2030-12-31 23:59:59' FROM `funciones`;

INSERT INTO `categories` (`catId`, `catName`, `catDsc`, `catStatus`) VALUES
(1, 'Navidad y Fin de Año', 'Árboles, esferas, renos y sets de temporada pintados a mano.', 'ACT'),
(2, 'Eventos, Bodas y Graduaciones', 'Recuerdos personalizados para celebraciones especiales.', 'ACT'),
(3, 'Flores, Botánica y Figuras', 'Rosas en relieve, ramos de cera, hongos y figuras decorativas.', 'ACT'),
(4, 'Velas en Recipiente y Aromáticas', 'Frascos y vasos de soja con aromas que calman y transforman tu espacio.', 'ACT'),
(5, 'Fechas Especiales', 'Ediciones para el Día del Maestro y pedidos grupales.', 'ACT');

INSERT INTO `products` (`catId`, `productName`, `productDsc`, `productPrice`, `productStock`, `productStatus`) VALUES
(1, 'Esferas navideñas en cuenco', 'Cuencos de cera de soja con flor de pascua y acebo, acompañados de esferas con detalles dorados.', 180.00, 12, 'ACT'),
(1, 'Árbol de Navidad en espiral', 'Árbol de cera de soja en forma de espiral, acabado verde y etiqueta CANDE.', 150.00, 15, 'ACT'),
(1, 'Mini árboles navideños', 'Pequeños árboles de cera en bolsa de organza con etiqueta, ideales como recuerdo.', 45.00, 40, 'ACT'),
(1, 'Reno navideño con lazo', 'Figura de reno en cera de soja blanca con lazo de satén rojo.', 140.00, 10, 'ACT'),
(1, 'Frasco navideño CANDE', 'Vela aromática en frasco de vidrio con tapa dorada, en tonos verde y rojo.', 160.00, 20, 'ACT'),
(1, 'Ángel navideño', 'Ángel de cera de soja presentado en caja individual.', 130.00, 12, 'ACT'),
(1, 'Tabletas navideñas de acebo', 'Tabletas aromáticas con hojas de acebo pintadas a mano y cordón para colgar.', 60.00, 30, 'ACT'),
(2, 'Recuerdo para boda en caja', 'Vela en caja transparente individual con lazo de satén verde olivo.', 85.00, 30, 'ACT'),
(2, 'Frasco recuerdo en organza', 'Mini frasco de vela con lazo dorado y bolsa de organza, listo para entregar.', 75.00, 30, 'ACT'),
(2, 'Birretes de graduación por mayor', 'Velas en forma de birrete con borla dorada para recuerdos de graduación.', 95.00, 40, 'ACT'),
(2, 'Vela birrete de graduación', 'Birrete de cera de soja en tono crema con borla dorada.', 110.00, 20, 'ACT'),
(2, 'Frasco personalizado con nombre', 'Vela en frasco con tapa dorada y etiqueta personalizada con el nombre que elijas.', 120.00, 25, 'ACT'),
(3, 'Suculenta en maceta de barro', 'Vela en forma de suculenta dentro de maceta de barro.', 150.00, 12, 'ACT'),
(3, 'Virgencita con lazo dorado', 'Figura religiosa de cera con flores secas y lazo dorado.', 190.00, 8, 'ACT'),
(3, 'Rosa en maceta', 'Rosa de cera de soja en maceta decorada con flores secas.', 160.00, 12, 'ACT'),
(3, 'Pila de libros', 'Vela en forma de libros apilados, disponible en rosa y café.', 150.00, 10, 'ACT'),
(3, 'Hongos decorativos', 'Hongos de cera en tonos fucsia y amarillo.', 130.00, 10, 'ACT'),
(3, 'Peonía roja', 'Flor de peonía de cera de soja pintada a mano.', 170.00, 8, 'ACT'),
(4, 'Velas postre en copa', 'Velas aromáticas en copa de vidrio con decoración tipo postre.', 220.00, 10, 'ACT'),
(4, 'Frasco con flores prensadas', 'Vela de soja en frasco con flores prensadas y tapa de madera.', 280.00, 12, 'ACT'),
(4, 'Granos de café aromáticos', 'Tabletas aromáticas en forma de grano de café.', 90.00, 25, 'ACT'),
(4, 'Pétalos de rosa', 'Vela de soja en frasco de vidrio con tapa de madera, aroma pétalos de rosa.', 280.00, 15, 'ACT'),
(5, 'Frasco Feliz día del Maestro', 'Vela en frasco con etiqueta temática para el Día del Maestro.', 200.00, 15, 'ACT'),
(5, 'Lápices Día del Maestro', 'Velas en forma de lápiz con tarjeta de Feliz día del Maestro.', 60.00, 40, 'ACT'),
(5, 'Flor Día del Maestro', 'Flor de cera en empaque individual con tarjeta del Día del Maestro.', 55.00, 40, 'ACT'),
(5, 'Vaso Mejor mamá del mundo', 'Vela en vaso de vidrio con rosa de cera y diseño Mejor mamá del mundo.', 230.00, 12, 'ACT');

