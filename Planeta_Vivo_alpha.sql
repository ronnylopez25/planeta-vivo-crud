-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 12-11-2026 a las 15:12:35
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Creación y selección de la Base de datos: `gestion_areas_verdes`
--
CREATE DATABASE IF NOT EXISTS `gestion_areas_verdes` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `gestion_areas_verdes`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `areas_verdes`
--

CREATE TABLE `areas_verdes` (
  `id_area` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `ubicacion` varchar(150) NOT NULL,
  `superficie_m2` decimal(10,2) DEFAULT NULL,
  `estado_actual` varchar(50) DEFAULT 'Óptimo',
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `areas_verdes`
--

INSERT INTO `areas_verdes` (`id_area`, `nombre`, `ubicacion`, `superficie_m2`, `estado_actual`, `descripcion`) VALUES
(1, 'Jardín Central Plaza Bolívar', 'Sector Centro, frente a la Catedral', 1250.50, 'Óptimo', 'Área verde principal con árboles centenarios, caminerías adoquinadas y jardineras ornamentales.'),
(2, 'Parque Recreacional El Bosque', 'Avenida Principal, Sector Norte', 3400.00, 'Requiere Atención', 'Zona recreativa con áreas de césped amplio, senderos ecológicos y parque infantil.'),
(3, 'Redoma de la Entrada Universitaria', 'Acceso Sur, Intersección Vial', 480.75, 'En Mantenimiento', 'Isla ajardinada con plantas xerófitas, palmeras y sistema de riego por goteo.'),
(4, 'Boulevard Paseo Los Árboles', 'Calle 5 entre Av. 2 y Av. 4', 920.00, 'Óptimo', 'Corredor peatonal arborizado con bancos, iluminación solar y arbustos de bajo mantenimiento.'),
(5, 'Jardín Botánico Didáctico', 'Campus Universitario, Bloque C', 1850.25, 'Crítico', 'Colección de especies autóctonas y medicinales afectada parcialmente por sequía en el sector oeste.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mantenimientos`
--

CREATE TABLE `mantenimientos` (
  `id_mantenimiento` int(11) NOT NULL,
  `id_area` int(11) NOT NULL,
  `id_personal` int(11) NOT NULL,
  `tipo_actividad` varchar(100) NOT NULL,
  `fecha_programada` date NOT NULL,
  `estado_tarea` varchar(30) DEFAULT 'Pendiente',
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `mantenimientos`
--

INSERT INTO `mantenimientos` (`id_mantenimiento`, `id_area`, `id_personal`, `tipo_actividad`, `fecha_programada`, `estado_tarea`, `observaciones`) VALUES
(1, 1, 3, 'Poda ornamental y desmalezado', '2026-11-10', 'Completado', 'Se realizó corte de césped y perfilado de setos sin novedades.'),
(2, 2, 5, 'Limpieza general y recolección de hojarasca', '2026-11-14', 'Pendiente', 'Se requiere camión para el traslado de desechos vegetales acumulados.'),
(3, 3, 4, 'Reparación de tubería de riego por goteo', '2026-11-12', 'En Progreso', 'Sustitución de 15 metros de manguera principal y dos válvulas obstruidas.'),
(4, 5, 2, 'Fertilización orgánica y control fitosanitario', '2026-11-16', 'Pendiente', 'Aplicar abono foliar y tratamiento preventivo contra hongos en especies medicinales.'),
(5, 4, 3, 'Poda de formación en árboles jóvenes', '2026-11-18', 'Programado', 'Despejar ramas bajas que obstruyen las luminarias solares del boulevard.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personal`
--

CREATE TABLE `personal` (
  `id_personal` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `cargo` varchar(50) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `correo` varchar(100) NOT NULL,
  `nombre_usuario` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `rol` enum('admin','personal') DEFAULT 'personal',
  `fecha_registro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `personal`
--

INSERT INTO `personal` (`id_personal`, `nombre`, `apellido`, `cargo`, `telefono`, `correo`, `nombre_usuario`, `password_hash`, `rol`, `fecha_registro`) VALUES
(1, 'Carlos', 'Mendoza', 'Coordinador de Áreas Verdes', '0414-5551020', 'cmendoza@areasverdes.org', 'cmendoza', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '2026-10-01 08:30:00'),
(2, 'María', 'Fernández', 'Ingeniera Agrónoma', '0424-5552031', 'mfernandez@areasverdes.org', 'mfernandez', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin', '2026-10-03 09:15:00'),
(3, 'José', 'Rojas', 'Jardinero Especializado', '0412-5553042', 'jrojas@areasverdes.org', 'jrojas', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHeF4l3v/5y7N.8uH4qR1lX9aB2cD3eF4G', 'personal', '2026-10-10 07:45:00'),
(4, 'Ana', 'Villalobos', 'Técnico en Sistemas de Riego', '0416-5554053', 'avillalobos@areasverdes.org', 'avillalobos', '$2y$10$kL9mN8oP7qR6sT5uV4wX3yZ2aB1cD0eF9gH8iJ7kL6mN5oP4qR3sT', 'personal', '2026-10-15 10:00:00'),
(5, 'Luis', 'Castillo', 'Operario de Mantenimiento', '0426-5555064', 'lcastillo@areasverdes.org', 'lcastillo', '$2y$10$zY9xW8vU7tS6rQ5pO4nM3lK2jI1hG0fE9dC8bA7zY6xW5vU4tS3rQ', 'personal', '2026-10-20 11:20:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reportes_danos`
--

CREATE TABLE `reportes_danos` (
  `id_reporte` int(11) NOT NULL,
  `id_area` int(11) NOT NULL,
  `usuario_reporta` varchar(100) NOT NULL,
  `descripcion_dano` text NOT NULL,
  `fecha_reporte` datetime DEFAULT current_timestamp(),
  `estado_reporte` varchar(30) DEFAULT 'Recibido'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `reportes_danos`
--

INSERT INTO `reportes_danos` (`id_reporte`, `id_area`, `usuario_reporta`, `descripcion_dano`, `fecha_reporte`, `estado_reporte`) VALUES
(1, 2, 'Ricardo Gómez', 'Rama de árbol caída sobre el sendero norte tras las lluvias nocturnas.', '2026-11-08 08:20:00', 'En Revisión'),
(2, 3, 'Elena Suárez', 'Fuga de agua en uno de los aspersores laterales de la redoma.', '2026-11-09 14:45:00', 'Atendido'),
(3, 5, 'Pedro Morales', 'Falta de riego en el sector oeste; varias plantas presentan marchitez severa.', '2026-11-11 10:10:00', 'Recibido'),
(4, 1, 'Laura Torres', 'Jardinera cercana a la fuente presenta bordes fracturados y tierra derramada.', '2026-11-11 16:30:00', 'Recibido'),
(5, 4, 'Andrés Peña', 'Acumulación de basura y daños menores en arbustos cercanos al banco 4.', '2026-11-12 09:05:00', 'En Revisión');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `areas_verdes`
--
ALTER TABLE `areas_verdes`
  ADD PRIMARY KEY (`id_area`);

--
-- Indices de la tabla `mantenimientos`
--
ALTER TABLE `mantenimientos`
  ADD PRIMARY KEY (`id_mantenimiento`),
  ADD KEY `fk_mantenimiento_area` (`id_area`),
  ADD KEY `fk_mantenimiento_personal` (`id_personal`);

--
-- Indices de la tabla `personal`
--
ALTER TABLE `personal`
  ADD PRIMARY KEY (`id_personal`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD UNIQUE KEY `nombre_usuario` (`nombre_usuario`);

--
-- Indices de la tabla `reportes_danos`
--
ALTER TABLE `reportes_danos`
  ADD PRIMARY KEY (`id_reporte`),
  ADD KEY `fk_reporte_area` (`id_area`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `areas_verdes`
--
ALTER TABLE `areas_verdes`
  MODIFY `id_area` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `mantenimientos`
--
ALTER TABLE `mantenimientos`
  MODIFY `id_mantenimiento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `personal`
--
ALTER TABLE `personal`
  MODIFY `id_personal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `reportes_danos`
--
ALTER TABLE `reportes_danos`
  MODIFY `id_reporte` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `mantenimientos`
--
ALTER TABLE `mantenimientos`
  ADD CONSTRAINT `fk_mantenimiento_area` FOREIGN KEY (`id_area`) REFERENCES `areas_verdes` (`id_area`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_mantenimiento_personal` FOREIGN KEY (`id_personal`) REFERENCES `personal` (`id_personal`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `reportes_danos`
--
ALTER TABLE `reportes_danos`
  ADD CONSTRAINT `fk_reporte_area` FOREIGN KEY (`id_area`) REFERENCES `areas_verdes` (`id_area`) ON DELETE CASCADE ON UPDATE CASCADE;

-- --------------------------------------------------------
--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `rol` enum('admin','usuario') NOT NULL DEFAULT 'usuario',
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `usuario` (`usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;