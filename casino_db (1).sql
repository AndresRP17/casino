-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 13-10-2025 a las 16:23:03
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `casino_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int(11) NOT NULL,
  `hora` time NOT NULL,
  `fecha` date NOT NULL,
  `turno` varchar(50) NOT NULL,
  `accion` varchar(50) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `plataforma` varchar(50) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `cliente` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `hora`, `fecha`, `turno`, `accion`, `usuario`, `plataforma`, `monto`, `cliente`) VALUES
(8, '14:08:00', '0000-00-00', 'mañana', 'retiro', 'admin', 'ruleta', 23132.00, ''),
(9, '14:16:00', '0000-00-00', 'mañana', 'retiro', 'admin', 'ruleta', 12.00, ''),
(10, '15:57:00', '2025-10-06', 'mañana', 'retiro', 'admin', 'ruleta', 1212.00, ''),
(11, '15:55:00', '2025-10-06', 'mañana', 'retiro', 'admin1', 'ruleta', 121212.00, ''),
(14, '19:58:00', '2025-10-09', 'mañana', 'retiro', 'admin', 'ruleta', 213213.00, ''),
(15, '19:48:00', '2025-10-06', 'mañana', 'retiro', 'admin', 'ruleta', 212312.00, ''),
(16, '19:48:00', '2025-10-06', 'mañana', 'retiro', 'admin', 'ruleta', 212312.00, ''),
(17, '19:48:00', '2025-10-06', 'mañana', 'retiro', 'admin', 'ruleta', 212312.00, ''),
(18, '19:48:00', '2025-10-06', 'mañana', 'retiro', 'admin', 'ruleta', 212312.00, ''),
(19, '19:48:00', '2025-10-06', 'mañana', 'retiro', 'admin', 'ruleta', 212312.00, ''),
(20, '19:48:00', '2025-10-06', 'mañana', 'retiro', 'admin', 'ruleta', 212312.00, ''),
(21, '20:38:00', '2025-10-06', 'noche', 'premio', 'admin1', 'ruleta', 100000.00, ''),
(22, '20:40:00', '2025-10-06', 'tarde', 'retiro', 'admin1', 'ruleta', 500000.00, ''),
(23, '20:47:00', '2025-10-06', 'noche', 'retiro', 'admin1', 'maquina', 500000.00, ''),
(25, '20:51:00', '2025-10-06', 'noche', 'retiro', 'admin1', 'online', 500000.00, ''),
(26, '20:53:00', '2025-10-06', 'tarde', 'premio', 'admin1', 'ruleta', 500000.00, ''),
(28, '19:56:00', '2025-10-06', 'noche', 'retiro', 'admin1', 'ruleta', 100000.00, ''),
(29, '20:06:00', '2025-10-06', 'mañana', 'retiro', 'admin1', 'ruleta', 100000.00, ''),
(30, '01:28:03', '2025-10-07', 'Noche', 'retiro', 'Pedro', 'ruleta', 312313.00, ''),
(35, '23:15:23', '2025-10-06', 'Tarde', 'ingreso', 'Juan', 'ruleta', 13246.00, 'carlitox'),
(36, '11:54:50', '2025-10-07', 'Mañana', 'ingreso', 'María', 'maquina', 1321332.00, ''),
(37, '11:55:06', '2025-10-07', 'Mañana', 'ingreso', 'María', 'ruleta', 13123.00, ''),
(40, '12:08:01', '2025-10-07', 'Mañana', 'retiro', 'María', 'maquina', 1312312.00, 'carlitos'),
(41, '12:11:22', '2025-10-07', 'Mañana', 'retiro', 'María', 'ruleta', 1312321.00, 'dwadw1'),
(43, '18:32:42', '2025-10-07', 'Tarde', 'premio', 'Juan', 'maquina', 1345.00, 'lkklkll'),
(108, '19:24:37', '2025-10-12', 'Tarde', 'premio', 'Juan', 'ruleta', 123456.00, 'jijo'),
(109, '19:34:41', '2025-10-12', 'Tarde', 'ingreso', 'Juan', 'ruleta', 99999999.99, 'dwadwdada'),
(110, '20:06:26', '2025-10-12', 'Tarde', 'ingreso', 'Juan', 'ruleta', 12312.00, 'dwadawd'),
(111, '20:06:34', '2025-10-12', 'Tarde', 'dawda', 'Juan', 'dawdaw', 123213.00, 'dwadaw');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `operaciones`
--

CREATE TABLE `operaciones` (
  `id_operacion` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `accion` enum('Ingreso','Egreso') NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `fecha_operacion` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `operaciones`
--

INSERT INTO `operaciones` (`id_operacion`, `id_cliente`, `accion`, `monto`, `fecha_operacion`) VALUES
(2, 18, 'Ingreso', 212312.00, '2025-10-06 18:53:04'),
(3, 19, 'Egreso', 212312.00, '2025-10-06 18:53:29'),
(4, 20, 'Egreso', 212312.00, '2025-10-06 18:53:53'),
(5, 21, 'Ingreso', 100000.00, '2025-10-06 19:37:50'),
(6, 22, 'Ingreso', 500000.00, '2025-10-06 19:39:41'),
(7, 23, 'Ingreso', 500000.00, '2025-10-06 19:47:01'),
(9, 25, 'Ingreso', 500000.00, '2025-10-06 19:51:44'),
(10, 26, 'Egreso', 500000.00, '2025-10-06 19:52:20'),
(13, 29, 'Egreso', 100000.00, '2025-10-06 20:06:40'),
(14, 30, 'Egreso', 312313.00, '2025-10-06 20:28:03'),
(19, 35, 'Ingreso', 13246.00, '2025-10-06 23:15:23'),
(20, 36, 'Ingreso', 1321332.00, '2025-10-07 11:54:50'),
(21, 37, 'Ingreso', 13123.00, '2025-10-07 11:55:06'),
(24, 40, 'Egreso', 1312312.00, '2025-10-07 12:08:01'),
(25, 41, 'Egreso', 1312321.00, '2025-10-07 12:11:22'),
(27, 43, 'Ingreso', 1345.00, '2025-10-07 18:32:42'),
(917, 108, 'Ingreso', 123456.00, '2025-10-12 19:24:37'),
(918, 109, 'Ingreso', 99999999.99, '2025-10-12 19:34:41'),
(919, 110, 'Ingreso', 12312.00, '2025-10-12 20:06:26'),
(920, 111, 'Egreso', 123213.00, '2025-10-12 20:06:34');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`);

--
-- Indices de la tabla `operaciones`
--
ALTER TABLE `operaciones`
  ADD PRIMARY KEY (`id_operacion`),
  ADD KEY `fk_cliente` (`id_cliente`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=113;

--
-- AUTO_INCREMENT de la tabla `operaciones`
--
ALTER TABLE `operaciones`
  MODIFY `id_operacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=922;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `operaciones`
--
ALTER TABLE `operaciones`
  ADD CONSTRAINT `fk_cliente` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`) ON DELETE CASCADE,
  ADD CONSTRAINT `operaciones_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
