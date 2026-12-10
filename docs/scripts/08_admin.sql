SET NAMES utf8mb4;
INSERT INTO `roles_usuarios` (`usercod`, `rolescod`, `roleuserest`, `roleuserfch`, `roleuserexp`)
SELECT `usercod`, 'ADMIN', 'ACT', NOW(), '2030-12-31 23:59:59'
FROM `usuario` WHERE `useremail` = 'admin@candevelas.com'
ON DUPLICATE KEY UPDATE `roleuserest` = 'ACT';

UPDATE `usuario` SET `usertipo` = 'ADM' WHERE `useremail` = 'admin@candevelas.com';
