-- Tourism Management System Database Schema
-- Database: turismo

CREATE DATABASE IF NOT EXISTS `turismo` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `turismo`;

-- --------------------------------------------------------
-- Table structure for table `usuarios`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `usuario` varchar(50) NOT NULL,
  `rango` varchar(50) NOT NULL DEFAULT 'usuario',
  `fotoU` longblob DEFAULT NULL,
  `contra` varchar(255) NOT NULL,
  `Nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `cedula` varchar(100) NOT NULL,
  `telefono` varchar(10) DEFAULT NULL,
  `direccion` varchar(100) NOT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `idx_usuario` (`usuario`),
  UNIQUE KEY `idx_correo` (`correo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `servicios`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `servicios` (
  `id_servicio` int(11) NOT NULL AUTO_INCREMENT,
  `imagen` longblob DEFAULT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` varchar(200) NOT NULL,
  `precio` decimal(10,2) NOT NULL DEFAULT 0.00,
  `stock_disponible` int(11) NOT NULL DEFAULT 0,
  `tipoS` varchar(50) NOT NULL,
  PRIMARY KEY (`id_servicio`),
  KEY `idx_tipo_servicio` (`tipoS`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `actividades`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `actividades` (
  `id_actividad` int(11) NOT NULL AUTO_INCREMENT,
  `tituloAct` varchar(255) NOT NULL,
  `descripcion_A` text NOT NULL,
  `normas_A` text NOT NULL,
  `imagen_A` longblob DEFAULT NULL,
  PRIMARY KEY (`id_actividad`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `imagenes_actividad`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `imagenes_actividad` (
  `id_imagen` int(11) NOT NULL AUTO_INCREMENT,
  `id_actividad` int(11) NOT NULL,
  `imagen` longblob NOT NULL,
  PRIMARY KEY (`id_imagen`),
  KEY `idx_img_actividad` (`id_actividad`),
  CONSTRAINT `fk_imagenes_actividad` FOREIGN KEY (`id_actividad`) REFERENCES `actividades` (`id_actividad`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `videos_actividad`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `videos_actividad` (
  `id_video` int(11) NOT NULL AUTO_INCREMENT,
  `id_actividad` int(11) NOT NULL,
  `video_url` varchar(255) NOT NULL,
  PRIMARY KEY (`id_video`),
  KEY `idx_vid_actividad` (`id_actividad`),
  CONSTRAINT `fk_videos_actividad` FOREIGN KEY (`id_actividad`) REFERENCES `actividades` (`id_actividad`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for table `compras`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `compras` (
  `id_compra` int(11) NOT NULL AUTO_INCREMENT,
  `id_user` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `fecha_compra` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `detalles` text DEFAULT NULL,
  PRIMARY KEY (`id_compra`),
  KEY `idx_compra_user` (`id_user`),
  CONSTRAINT `fk_compras_usuario` FOREIGN KEY (`id_user`) REFERENCES `usuarios` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Seed Data
-- Default password: password123 (hashed with BCRYPT)
-- --------------------------------------------------------
INSERT INTO `usuarios` (`id_user`, `usuario`, `rango`, `fotoU`, `contra`, `Nombre`, `apellido`, `correo`, `cedula`, `telefono`, `direccion`) VALUES
(1, 'admin', 'admin', NULL, '$2y$10$e8Tj4p0FwQsm1kI3Zc5DzeL2l9Fbv0V4q8O3z8uR9j7v2n1j4Fv6e', 'Administrador', 'General', 'admin@turismo.local', '1700000001', '0999999999', 'Av. Central y Principal'),
(2, 'cliente', 'usuario', NULL, '$2y$10$e8Tj4p0FwQsm1kI3Zc5DzeL2l9Fbv0V4q8O3z8uR9j7v2n1j4Fv6e', 'Juan', 'Perez', 'cliente@turismo.local', '1700000002', '0988888888', 'Calle Secundaria 123')
ON DUPLICATE KEY UPDATE `id_user`=`id_user`;

INSERT INTO `servicios` (`id_servicio`, `imagen`, `nombre`, `descripcion`, `precio`, `stock_disponible`, `tipoS`) VALUES
(1, NULL, 'Tour de Cascadas', 'Recorrido guiado por las principales cascadas de la region con equipo de seguridad incluido.', 25.00, 30, 'Tour'),
(2, NULL, 'Canopy de Aventura', 'Circuito de 5 cables suspendidos a traves del bosque nuboso.', 18.50, 25, 'Aventura'),
(3, NULL, 'Kayak en Rio', 'Navegacion en rio con guia certificado y chaleco salvavidas.', 20.00, 15, 'Deportes'),
(4, NULL, 'Almuerzo Campestre Tradicional', 'Plato tipico tradicional con bebida natural y postre de la casa.', 8.50, 50, 'Gastronomia')
ON DUPLICATE KEY UPDATE `id_servicio`=`id_servicio`;

INSERT INTO `actividades` (`id_actividad`, `tituloAct`, `descripcion_A`, `normas_A`, `imagen_A`) VALUES
(1, 'Senderismo Ecologico Guiado', 'Caminata interpretativa por senderos ecologicos para observacion de flora y fauna nativa.', 'Usar calzado adecuado para caminata, llevar hidratacion personal y respetar la senalizacion de los senderos.', NULL),
(2, 'Camping y Observacion Astronomica', 'Noche de acampada con fogata controlada y observacion guiada de constelaciones.', 'No encender fogatas fuera de areas designadas, recoger todos los residuos y mantener silencio en horario nocturno.', NULL)
ON DUPLICATE KEY UPDATE `id_actividad`=`id_actividad`;
