SET NAMES utf8mb4;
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
