-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 04-11-2025 a las 12:49:26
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
-- Base de datos: `sistema`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(15) NOT NULL,
  `apellido` varchar(15) NOT NULL,
  `fecha` date NOT NULL,
  `mail` varchar(50) NOT NULL,
  `usuario` varchar(15) NOT NULL,
  `contrasenia` varchar(10) NOT NULL,
  `rol` varchar(10) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `apellido`, `fecha`, `mail`, `usuario`, `contrasenia`, `rol`) VALUES
(4, 'Natalia', 'Sarmiento', '2005-04-03', 'natalia@natalia.com', 'natalia', '123456', 'user'),
(5, 'Mariano', 'Sotelo', '2004-10-21', 'mariano@mariano.com', 'mariano', '1234', 'user'),
(6, 'Elias', 'oporto', '2025-09-20', 'si@gmail.com', 'abril', '1234', 'admin'),
(7, 'davo', 'xeneize', '2025-09-20', 'boca@gmail.con', 'davo21', '1234', 'user'),
(8, 'fsfsfs', 'fsfsfs', '2025-09-22', 'fsfsfs@gmail.com', 'fsfsfs', 'fsfsf', 'user'),
(9, 'davo', 'fdaf', '2025-09-03', 'fafa@fadf.com', 'fede', '1234', 'user'),
(10, '', '', '0000-00-00', '', '', '', 'user'),
(11, '', '', '0000-00-00', '', '', '', 'user');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
