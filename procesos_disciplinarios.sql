-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 04-11-2024 a las 18:40:34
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
-- Base de datos: `procesos_disciplinarios`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estudiante`
--

CREATE TABLE `estudiante` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(100) DEFAULT NULL,
  `Correo` varchar(200) DEFAULT NULL,
  `Contrasena` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estudiante`
--

INSERT INTO `estudiante` (`id`, `Nombre`, `Correo`, `Contrasena`) VALUES
(218321893, 'Emmanuel ', 'emmapino21@gmail.com', '172389721937182'),
(1042152054, 'Emmanuel Pino', 'emmapino21@gmail.com', 'Cristianoronaldo8221');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `padre_familia`
--

CREATE TABLE `padre_familia` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(100) DEFAULT NULL,
  `Correo` varchar(200) DEFAULT NULL,
  `Contrasena` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `padre_familia`
--

INSERT INTO `padre_familia` (`id`, `Nombre`, `Correo`, `Contrasena`) VALUES
(6759896, 'Santiago', 'juan@gmail.com', '12345678');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `procesos`
--

CREATE TABLE `procesos` (
  `id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `grado_id` int(11) NOT NULL,
  `nombre_estudiante` varchar(100) NOT NULL,
  `cel` varchar(15) DEFAULT NULL,
  `descripcion` text NOT NULL,
  `tipo_infraccion` enum('Tipo 1','Tipo 2','Tipo 3') NOT NULL,
  `notificacion` text DEFAULT NULL,
  `nombre_docente` varchar(100) DEFAULT NULL,
  `version_estudiante` text DEFAULT NULL,
  `testigos` text DEFAULT NULL,
  `estrategia` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `procesos`
--

INSERT INTO `procesos` (`id`, `fecha`, `grado_id`, `nombre_estudiante`, `cel`, `descripcion`, `tipo_infraccion`, `notificacion`, `nombre_docente`, `version_estudiante`, `testigos`, `estrategia`) VALUES
(3, '2024-10-18', 2, 'Emmasd', '381293890123', 'kjsdakdñlksalkdas', 'Tipo 2', 'sadjaskjdklajskld', 'sandksjadljaslkjdk', 'smdklsakdjlksajkds', 'sdkflñkldsf', 'asdmsjdjkasld'),
(4, '2024-10-18', 3, 'Emmanuel', '30021551823', 'el estudiante le pega un boquero a otro', 'Tipo 3', 'agresion', 'Santiago', 'Ataque a otro', 'Santiago ', 'prevencion'),
(5, '2024-10-18', 4, 'pepe', '0892830912', 'me pego', 'Tipo 2', 'le pego', 'Santiago', 'EL me pego', 'Santiago ', 'Cuidado'),
(6, '2024-10-18', 2, 'julian taborda', '31828021974', 'le pego', 'Tipo 2', 'le pego a juan', 'julian', 'kfhfiw', 'eduardo emmanuel', 'mejorar la convivencia'),
(7, '2024-10-27', 6, 'Emmanuel', '3293849324', 'jodio', 'Tipo 2', 'asjdkasjkdjasd', 'Lilo', 'jodi', 'Jhan Ever', 'No joder'),
(8, '2024-10-27', 3, 'iuyiuio', '3293849324', 'jiuouoip', 'Tipo 3', 'jjijiuopiopio', 'iouiouuio', 'ojiojop', 'jiopipo', 'No joder');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `profesores`
--

CREATE TABLE `profesores` (
  `id` int(11) NOT NULL,
  `Nombre` varchar(100) DEFAULT NULL,
  `Contrasena` varchar(250) DEFAULT NULL,
  `Correo` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `profesores`
--

INSERT INTO `profesores` (`id`, `Nombre`, `Contrasena`, `Correo`) VALUES
(5232128, 'eduardo', '12345', 'eduanandrem@gmail.com'),
(2147483647, 'Julio', '7sajkdakjldask', 'julio@gmail.com');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `estudiante`
--
ALTER TABLE `estudiante`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `padre_familia`
--
ALTER TABLE `padre_familia`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `procesos`
--
ALTER TABLE `procesos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `grado_id` (`grado_id`);

--
-- Indices de la tabla `profesores`
--
ALTER TABLE `profesores`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `procesos`
--
ALTER TABLE `procesos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
