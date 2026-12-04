-- ==========================================================
-
-- ==========================================================

CREATE DATABASE IF NOT EXISTS `cursophp_adso` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `cursophp_adso`;

-- DROP TABLE IF EXISTS `usuarios`;

CREATE TABLE IF NOT EXISTS `usuarios` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `usuario` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `fecha_registro` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Usuario de prueba (sección 3.3.5 de la guía)
--   Correo:     demo@sena.edu.co
--   Contraseña: PasswordDemo2026!
-- Hash generado con password_hash('PasswordDemo2026!', PASSWORD_BCRYPT)
INSERT IGNORE INTO `usuarios` (`usuario`, `password`, `email`) VALUES
('demo', '$2y$10$Aczk.lEbhvaxHyb/SPMX/uBR/pj9VpetMcZ6.qe4Rz7hjRbRduE7q', 'demo@sena.edu.co');
