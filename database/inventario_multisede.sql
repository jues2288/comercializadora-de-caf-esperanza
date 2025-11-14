-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 14-11-2025 a las 21:28:09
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
-- Base de datos: `inventario_multisede`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras_cafe`
--

CREATE TABLE `compras_cafe` (
  `id` int(11) NOT NULL,
  `cedula` varchar(20) DEFAULT NULL,
  `nombre` varchar(50) DEFAULT NULL,
  `apellido` varchar(50) DEFAULT NULL,
  `tipo_cafe` varchar(20) DEFAULT NULL,
  `peso` decimal(10,2) DEFAULT NULL,
  `valor_kilo` decimal(10,2) DEFAULT NULL,
  `total` decimal(12,2) DEFAULT NULL,
  `fecha` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimientos`
--

CREATE TABLE `movimientos` (
  `id` int(11) NOT NULL,
  `tipo` enum('entrada','salida') NOT NULL,
  `sede_origen` int(11) DEFAULT NULL,
  `sede_destino` int(11) DEFAULT NULL,
  `producto_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `sede_id` int(11) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `movimientos`
--

INSERT INTO `movimientos` (`id`, `tipo`, `sede_origen`, `sede_destino`, `producto_id`, `cantidad`, `sede_id`, `fecha`) VALUES
(1, 'entrada', NULL, NULL, 4, 55, 2, '2025-11-08 21:22:04'),
(3, 'salida', NULL, NULL, 4, 10, 2, '2025-11-10 12:51:03'),
(4, 'salida', NULL, NULL, 4, 10, 2, '2025-11-10 12:51:53'),
(5, 'entrada', NULL, NULL, 4, 20, 2, '2025-11-10 12:52:36'),
(6, 'salida', NULL, NULL, 4, 57, 2, '2025-11-10 12:55:55'),
(7, 'entrada', NULL, NULL, 5, 8, 2, '2025-11-10 12:56:13'),
(8, 'entrada', NULL, NULL, 6, 8, 2, '2025-11-10 12:56:35'),
(9, 'entrada', NULL, NULL, 6, 8, 2, '2025-11-10 12:59:25'),
(10, 'salida', NULL, NULL, 6, 8, 2, '2025-11-10 13:01:31'),
(11, 'salida', NULL, NULL, 6, 7, 2, '2025-11-10 13:01:48'),
(12, 'entrada', NULL, NULL, 7, 0, 2, '2025-11-10 13:13:36'),
(13, 'entrada', NULL, NULL, 8, 80, 1, '2025-11-10 13:19:44'),
(14, 'entrada', NULL, NULL, 9, 34, 1, '2025-11-10 13:20:15'),
(15, 'entrada', NULL, NULL, 10, 25, 1, '2025-11-10 13:20:25'),
(16, 'entrada', NULL, NULL, 11, 0, 1, '2025-11-10 13:20:34'),
(17, 'entrada', NULL, NULL, 13, 23, 3, '2025-11-10 13:32:28'),
(18, 'entrada', NULL, NULL, 14, 8, 3, '2025-11-10 13:32:39'),
(19, 'entrada', NULL, NULL, 15, 1, 3, '2025-11-10 13:32:45'),
(20, 'entrada', NULL, NULL, 16, 0, 3, '2025-11-10 13:32:50'),
(21, 'entrada', NULL, NULL, 17, 54, 4, '2025-11-10 13:33:21'),
(22, 'entrada', NULL, NULL, 18, 25, 4, '2025-11-10 13:33:31'),
(23, 'entrada', NULL, NULL, 19, 5, 4, '2025-11-10 13:33:41'),
(24, 'entrada', NULL, NULL, 20, 1, 4, '2025-11-10 13:33:46'),
(25, 'entrada', NULL, NULL, 21, 12, 5, '2025-11-10 13:34:06'),
(26, 'entrada', NULL, NULL, 22, 0, 5, '2025-11-10 13:34:11'),
(27, 'entrada', NULL, NULL, 23, 90, 5, '2025-11-10 13:34:19'),
(28, 'entrada', NULL, NULL, 24, 0, 5, '2025-11-10 13:34:32'),
(29, 'salida', NULL, NULL, 4, 7, 2, '2025-11-10 13:40:27'),
(30, 'salida', NULL, NULL, 4, 2, 2, '2025-11-10 13:40:38'),
(31, 'entrada', NULL, NULL, 5, 6, 2, '2025-11-10 13:40:55'),
(32, '', NULL, NULL, 21, 0, 5, '2025-11-12 15:09:41'),
(33, '', NULL, NULL, 21, 24, 5, '2025-11-12 15:10:17'),
(34, '', NULL, NULL, 23, 130, 5, '2025-11-12 15:10:28'),
(35, '', NULL, NULL, 13, 25, 3, '2025-11-12 15:13:07'),
(36, '', NULL, NULL, 14, 14, 3, '2025-11-12 15:13:12'),
(37, '', NULL, NULL, 15, 3, 3, '2025-11-12 15:13:19'),
(38, '', NULL, NULL, 4, 28, 2, '2025-11-12 15:15:12'),
(39, '', NULL, NULL, 5, 30, 2, '2025-11-12 15:15:19'),
(40, '', NULL, NULL, 6, 4, 2, '2025-11-12 15:15:27'),
(41, '', NULL, NULL, 17, 67, 4, '2025-11-12 15:16:11'),
(42, '', NULL, NULL, 18, 50, 4, '2025-11-12 15:16:17'),
(43, '', NULL, NULL, 18, 78, 4, '2025-11-12 15:17:04'),
(44, '', NULL, NULL, 19, 15, 4, '2025-11-12 15:17:31'),
(45, 'entrada', NULL, NULL, 25, 7, 4, '2025-11-12 15:17:47'),
(46, '', NULL, NULL, 20, 0, 4, '2025-11-12 15:19:55'),
(47, 'entrada', NULL, NULL, 26, 0, 3, '2025-11-12 15:20:44'),
(48, 'entrada', NULL, NULL, 27, 1, 2, '2025-11-12 15:21:11'),
(49, 'entrada', NULL, NULL, 28, 0, 5, '2025-11-12 15:21:34'),
(50, 'entrada', NULL, NULL, 29, 0, 1, '2025-11-12 15:22:04'),
(51, '', NULL, NULL, 23, 102, 5, '2025-11-12 15:26:07');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `categoria` varchar(100) DEFAULT NULL,
  `cantidad` int(11) DEFAULT 0,
  `sede_id` int(11) DEFAULT NULL,
  `fecha_agregado` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `categoria`, `cantidad`, `sede_id`, `fecha_agregado`) VALUES
(4, 'P1', NULL, NULL, 28, 2, '2025-11-08 21:18:57'),
(5, 'R', NULL, NULL, 30, 2, '2025-11-10 12:56:13'),
(6, 'St1', NULL, NULL, 4, 2, '2025-11-10 12:56:35'),
(7, 'St2', NULL, NULL, 0, 2, '2025-11-10 13:13:36'),
(8, 'P1', NULL, NULL, 80, 1, '2025-11-10 13:19:44'),
(9, 'R', NULL, NULL, 34, 1, '2025-11-10 13:20:15'),
(10, 'St1', NULL, NULL, 25, 1, '2025-11-10 13:20:25'),
(11, 'St2', NULL, NULL, 0, 1, '2025-11-10 13:20:34'),
(13, 'P1', NULL, NULL, 25, 3, '2025-11-10 13:32:28'),
(14, 'R', NULL, NULL, 14, 3, '2025-11-10 13:32:39'),
(15, 'St1', NULL, NULL, 3, 3, '2025-11-10 13:32:45'),
(16, 'St2', NULL, NULL, 0, 3, '2025-11-10 13:32:50'),
(17, 'P1', NULL, NULL, 67, 4, '2025-11-10 13:33:21'),
(18, 'R', NULL, NULL, 78, 4, '2025-11-10 13:33:31'),
(19, 'St1', NULL, NULL, 15, 4, '2025-11-10 13:33:41'),
(20, 'St2', NULL, NULL, 0, 4, '2025-11-10 13:33:46'),
(21, 'P1', NULL, NULL, 24, 5, '2025-11-10 13:34:06'),
(22, 'R', NULL, NULL, 0, 5, '2025-11-10 13:34:11'),
(23, 'St1', NULL, NULL, 102, 5, '2025-11-10 13:34:19'),
(24, 'St2', NULL, NULL, 0, 5, '2025-11-10 13:34:32'),
(25, 'Cacao', NULL, NULL, 7, 4, '2025-11-12 15:17:47'),
(26, 'Cacao', NULL, NULL, 0, 3, '2025-11-12 15:20:44'),
(27, 'Cacao', NULL, NULL, 1, 2, '2025-11-12 15:21:11'),
(28, 'Cacao', NULL, NULL, 0, 5, '2025-11-12 15:21:34'),
(29, 'Cacao', NULL, NULL, 0, 1, '2025-11-12 15:22:04');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sedes`
--

CREATE TABLE `sedes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `sedes`
--

INSERT INTO `sedes` (`id`, `nombre`, `direccion`, `fecha_creacion`) VALUES
(1, 'Sede Central', 'Calle 10 #20-30', '2025-11-08 21:00:59'),
(2, 'Canalón', 'Carrera 5 #50-10', '2025-11-08 21:00:59'),
(3, 'A.Lopez', 'A.Lopez', '2025-11-10 12:29:11'),
(4, 'Pescador', 'Pescador', '2025-11-10 12:29:26'),
(5, 'Finca', 'Finca', '2025-11-10 12:29:36');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('admin','sede') NOT NULL DEFAULT 'sede',
  `sede_id` int(11) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password`, `rol`, `sede_id`, `fecha_registro`) VALUES
(3, 'canalon', 'canalon@gmail.com', '$2y$10$JWsJt/DBNSxFi7FBXeLePOuhzw60AIIu0yJCNOxMR8MlKG83Xb3dy', 'sede', 2, '2025-11-08 21:04:41'),
(4, 'principal', 'principal@gmail.com', '$2y$10$2lK9QHYAmOycPoDva/Je5e8YF4eUPfrFsStyxqFnJYaaYN2prgnOm', 'admin', NULL, '2025-11-08 21:05:43'),
(5, 'A.Lopez', 'lopez@gmail.com', '$2y$10$iCdpFvHHUJ0s3BnxUz2Vpu0ZF0GISypqb1EYu97Sejw6seRMilGUK', 'sede', 3, '2025-11-08 21:12:44'),
(6, 'Pescador', 'pescador@gmail.com', '$2y$10$M.bYvP0Tl18ICLBknq5TbeDCBwOIptnR1kK15qZmVm4451IK4s4wO', 'sede', 4, '2025-11-10 12:44:21'),
(7, 'Finca', 'finca@gmail.com', '$2y$10$AWue9GU0ZVEmVnKRfGHXh.KuZJ9gHZFGJSG0y09i2EgUdcRRiwY6u', 'sede', 5, '2025-11-10 12:45:49');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `compras_cafe`
--
ALTER TABLE `compras_cafe`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `movimientos`
--
ALTER TABLE `movimientos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `producto_id` (`producto_id`),
  ADD KEY `sede_id` (`sede_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sede_id` (`sede_id`);

--
-- Indices de la tabla `sedes`
--
ALTER TABLE `sedes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `sede_id` (`sede_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `compras_cafe`
--
ALTER TABLE `compras_cafe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `movimientos`
--
ALTER TABLE `movimientos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT de la tabla `sedes`
--
ALTER TABLE `sedes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `movimientos`
--
ALTER TABLE `movimientos`
  ADD CONSTRAINT `movimientos_ibfk_1` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`),
  ADD CONSTRAINT `movimientos_ibfk_2` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id`);

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
