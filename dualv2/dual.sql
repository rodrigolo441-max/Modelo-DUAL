-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 29-03-2023 a las 18:18:38
-- Versión del servidor: 10.4.27-MariaDB
-- Versión de PHP: 8.0.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `dual`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `administradores`
--

CREATE TABLE `administradores` (
  `idAdministrador` int(11) NOT NULL,
  `usuario` text NOT NULL,
  `password` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `administradores`
--

INSERT INTO `administradores` (`idAdministrador`, `usuario`, `password`) VALUES
(1, 'adar4', '12345');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asesores`
--

CREATE TABLE `asesores` (
  `idAsesor` int(11) NOT NULL,
  `nombres` text NOT NULL,
  `apellidos` text NOT NULL,
  `usuario` text NOT NULL,
  `password` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `asesores`
--

INSERT INTO `asesores` (`idAsesor`, `nombres`, `apellidos`, `usuario`, `password`) VALUES
(1, 'Fernando', 'Lascuráin Borbolla', 'Fernando68', '12345'),
(2, 'Enrique', 'Basurto García', 'Quique70', '12345'),
(4, 'Luis Gabriel', 'Aranda Rodríguez', 'luis@gmail.com', '12345'),
(5, 'Hector', 'Bonilla Lopez', 'hector01', '12345'),
(7, 'Héctor Antonio', 'Valverde Medina', 'valverde01', '12345'),
(8, 'Abraham', 'Ayala', 'abraham10', '12345'),
(9, 'Saul Alejandro', 'Diaz Compean', 'saul01', '12345');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `docentes`
--

CREATE TABLE `docentes` (
  `idDocente` int(11) NOT NULL,
  `nombres` text NOT NULL,
  `apellidos` text NOT NULL,
  `usuario` text NOT NULL,
  `password` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `docentes`
--

INSERT INTO `docentes` (`idDocente`, `nombres`, `apellidos`, `usuario`, `password`) VALUES
(1, 'Martha Cecilia', 'Rodríguez Martínez', 'Martha7', '12345'),
(2, 'Gerardo Arturo', 'Pruneda Avila', 'pruneda01', '12345'),
(4, 'David Rey', 'de la O Ibañez', 'david01', '12345'),
(5, 'Juan Carlos', 'de la Garza Gonzalez', 'juancarlos01', '12345'),
(6, 'David Enrique', 'Danés Villalobos', 'david01', '12345'),
(7, 'Sergio Ulises', 'Galván Contreras', 'sergio01', '12345'),
(8, 'Consuelo Elizabeth', 'Pérez Duran', 'elizabethPD', '12345'),
(9, 'Benito', 'Guzmán Gonzalez', 'benito01', '12345');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empresas`
--

CREATE TABLE `empresas` (
  `idEmpresa` int(11) NOT NULL,
  `nombreEmp` text NOT NULL,
  `colonia` text NOT NULL,
  `municipio` enum('Santa Catarina','Monterrey','García','San Pedro','Otro') NOT NULL,
  `calle` text NOT NULL,
  `numero` text NOT NULL,
  `cp` text NOT NULL,
  `giro` text NOT NULL,
  `parqueIndustrial` enum('si','no') NOT NULL,
  `nombreC` text NOT NULL,
  `telefono` text NOT NULL,
  `correo` text NOT NULL,
  `puesto` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `empresas`
--

INSERT INTO `empresas` (`idEmpresa`, `nombreEmp`, `colonia`, `municipio`, `calle`, `numero`, `cp`, `giro`, `parqueIndustrial`, `nombreC`, `telefono`, `correo`, `puesto`) VALUES
(10, 'Seguros Chubb', 'Del valle', 'San Pedro', 'Gómez Morin', '500', '66000', 'Magnifico', 'no', 'Abraham Ayala', '8126399429', 'abraham@gmail.com', 'coordinador'),
(12, 'La costeña', 'Iztapalapa', 'Santa Catarina', 'Adolfo Lopez Mateos', '128', '11333', 'Para adentro', 'no', 'Fernando Lascuraín', '5580809090', 'fernando@gmail.com', 'Presidente de empresa'),
(13, 'Ghoner', 'Iztapalapa', 'Santa Catarina', 'Adolfo Lopez Mateos', '128', '11333', 'Para adentro', 'si', 'Fernando Lascuraín', '8126399429', 'rodrigo@gmail.com', 'Presidente de empresa'),
(14, 'Ghoner', 'Iztapalapa', 'Santa Catarina', 'Adolfo Lopez Mateos', '400', '11333', '60 grados', 'si', 'Fernando Lascuraín', '5580809090', 'osiel@gmail.com', 'Supervisor'),
(15, 'La costeña', 'Iztapalapa', 'Monterrey', 'Carretera a Garcia', '400', '1000', 'Para adentro', 'si', 'Fernando Lascuraín', '8190234417', 'roger@gmail.com', 'Supervisor'),
(16, 'La costeña', 'Iztapalapa', 'Monterrey', 'Adolfo Lopez Mateos', '128', '11333', 'Para adentro', 'si', 'Fernando Lascuraín', '8131768388', 'osiel@gmail.com', 'Presidente de empresa'),
(17, 'Ghoner', 'Iztapalapa', 'Santa Catarina', 'Adolfo Lopez Mateos', '400', '11333', 'Para adentro', 'si', 'Fernando Lascuraín', '5580809090', 'fernando@gmail.com', 'Supervisor');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evaluacion_a`
--

CREATE TABLE `evaluacion_a` (
  `id_EA` int(11) NOT NULL,
  `rango` varchar(10) NOT NULL,
  `calificacion` varchar(10) NOT NULL,
  `retro` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `evaluacion_d`
--

CREATE TABLE `evaluacion_d` (
  `id_ED` int(11) NOT NULL,
  `rango` varchar(10) NOT NULL,
  `calificacion` varchar(10) NOT NULL,
  `retro` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `evaluacion_d`
--

INSERT INTO `evaluacion_d` (`id_ED`, `rango`, `calificacion`, `retro`) VALUES
(1, '', '', ''),
(5, 'Aprovado', '5', 'holaaaa'),
(6, 'Reprobado', '1', '<p>holaaaa'),
(7, 'Aprovado', '8', '<p>xdxdxdx'),
(8, 'Reprobado', '2', '<p>ipipipp'),
(9, 'Aprovado', '6', '<p>xxdxdxd'),
(12, 'Aprovado', '6', '<p>holas</p>'),
(13, 'Aprovado', '10', '<p>Vas excelente compa</p>');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `postulados`
--

CREATE TABLE `postulados` (
  `idPostulado` int(11) NOT NULL,
  `nombres` text NOT NULL,
  `apellidos` text NOT NULL,
  `matricula` int(11) NOT NULL,
  `carrera` enum('Desarrollo y Gestión de Software','Mecatrónica','Sistemas Productivos','Mantenimiento Industrial','Innovación de Negocios y Mercadotecnia','Gestión Institucional Educativa y Curricular') NOT NULL,
  `cuatrimestre` enum('1','2','3','4','5','6','7','8','9','10','11') NOT NULL,
  `correo` text NOT NULL,
  `telefono` text NOT NULL,
  `empresa` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `postulados`
--

INSERT INTO `postulados` (`idPostulado`, `nombres`, `apellidos`, `matricula`, `carrera`, `cuatrimestre`, `correo`, `telefono`, `empresa`) VALUES
(8, 'Karla Vanessa', 'Reyna Muñoz', 23997, 'Desarrollo y Gestión de Software', '9', 'kvreyna@gmail.com', '4178983090', 'H E B'),
(10, 'Jose Antonio', 'Pérez Ramirez', 11212, 'Desarrollo y Gestión de Software', '1', 'pepe@gmail.com', '8190902324', ''),
(11, 'Itzel', 'García Rodriguez', 11212, 'Desarrollo y Gestión de Software', '11', 'itzel@gmail.com', '8190902324', ''),
(13, 'Luis Gabriel', 'García Rodriguez', 22333, 'Mecatrónica', '11', 'dany@gmail.com', '8190902324', 'lecheria'),
(15, 'Yazmín Alejandra', 'Garza Muñoz', 16588, 'Gestión Institucional Educativa y Curricular', '11', 'yazmin@gmail.com', '8190902324', ''),
(16, 'Nicolás Aldair', 'Harper García', 19040, 'Mecatrónica', '4', 'nicky@gmail.com', '8120040214', 'Gonher'),
(18, 'Jesús Alejandro', 'Muñoz García', 16613, 'Desarrollo y Gestión de Software', '11', 'jesus.alejandro9650@gmail.com', '8126399429', 'Seguros Chubb'),
(38, 'Karen Alejandra', 'Salas Ortíz', 19990, 'Desarrollo y Gestión de Software', '11', 'karen@gmail.com', '8190234417', 'Fime'),
(40, 'Roger', 'Diaz Compean', 16613, 'Desarrollo y Gestión de Software', '1', 'roger@gmail.com', '8126399429', 'N/A'),
(42, 'Alejandro', 'Valverde Villanueva', 16613, 'Desarrollo y Gestión de Software', '11', 'alejandro@gmail.com', '8126399429', ''),
(43, 'Roger', 'Guzmán Gonzalez', 19990, 'Desarrollo y Gestión de Software', '11', 'gerardo@gmail.com', '8126399429', ''),
(44, 'Roger', 'Guzmán Gonzalez', 19990, 'Desarrollo y Gestión de Software', '11', 'gerardo@gmail.com', '8126399429', ''),
(45, 'Roger', 'Guzmán Gonzalez', 19990, 'Desarrollo y Gestión de Software', '11', 'gerardo@gmail.com', '8126399429', ''),
(46, 'Roger', 'Guzmán Gonzalez', 19990, 'Desarrollo y Gestión de Software', '11', 'gerardo@gmail.com', '8126399429', ''),
(47, 'Roger', 'Guzmán Gonzalez', 16613, 'Desarrollo y Gestión de Software', '1', 'rodrigo@gmail.com', '8124240808', ''),
(48, 'Martha ', 'Rodríguez Martinez', 16613, 'Mecatrónica', '1', 'fernando@gmail.com', '8126399429', ''),
(49, 'Martha ', 'Rodríguez Martinez', 16613, 'Mecatrónica', '1', 'fernando@gmail.com', '8126399429', ''),
(50, 'rodrigo alexis', 'Guzmán Gonzalez', 16613, 'Desarrollo y Gestión de Software', '1', 'rodrigo@gmail.com', '8126399429', ''),
(51, 'rodrigo alexis', 'Guzmán Gonzalez', 16613, 'Desarrollo y Gestión de Software', '1', 'rodrigo@gmail.com', '8126399429', ''),
(52, 'rodrigo alexis', 'Guzmán Gonzalez', 16613, 'Desarrollo y Gestión de Software', '1', 'rodrigo@gmail.com', '8126399429', ''),
(53, 'rodrigo alexis', 'Guzmán Gonzalez', 16613, 'Desarrollo y Gestión de Software', '1', 'rodrigo@gmail.com', '8126399429', ''),
(54, 'Roger', 'Diaz Compean', 16613, 'Desarrollo y Gestión de Software', '1', 'osiel@gmail.com', '8126399429', ''),
(55, 'Roger', 'Diaz Compean', 16613, 'Desarrollo y Gestión de Software', '1', 'osiel@gmail.com', '8126399429', ''),
(56, 'Roger', 'Diaz Compean', 16613, 'Desarrollo y Gestión de Software', '1', 'osiel@gmail.com', '8126399429', ''),
(57, 'Roger', 'Martinez Olvera', 20310, 'Innovación de Negocios y Mercadotecnia', '11', 'gruiz@utsc.edu.mx', '8126399429', ''),
(58, 'rodrigo alexis', 'Diaz Compean', 20310, 'Gestión Institucional Educativa y Curricular', '11', 'gruiz@utsc.edu.mx', '5580809090', 'Ni idea');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reportes`
--

CREATE TABLE `reportes` (
  `idReporte` int(11) NOT NULL,
  `matricula` text NOT NULL,
  `nombre` text NOT NULL,
  `apellidos` text NOT NULL,
  `carrera` enum('Desarrollo y Gestión de Software','Mecatrónica','Sistemas Productivos','Mantenimiento Industrial','Innovación de Negocios y Mercadotecnia','Gestión Institucional Educativa y Curricular') NOT NULL,
  `empresa` text NOT NULL,
  `docente` text NOT NULL,
  `semana` enum('1','2','3','4','5','6','7','8','9','10','11','12') NOT NULL,
  `f_Inicio` date NOT NULL,
  `f_Fin` date NOT NULL,
  `grado_y_grupo` text NOT NULL,
  `fecha_L` date NOT NULL,
  `resumen_L` text DEFAULT NULL,
  `fecha_M` date NOT NULL,
  `resumen_M` text DEFAULT NULL,
  `fecha_Mi` date NOT NULL,
  `resumen_Mi` text DEFAULT NULL,
  `fecha_J` date NOT NULL,
  `resumen_J` text DEFAULT NULL,
  `fecha_V` date NOT NULL,
  `resumen_V` text DEFAULT NULL,
  `archivo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `reportes`
--

INSERT INTO `reportes` (`idReporte`, `matricula`, `nombre`, `apellidos`, `carrera`, `empresa`, `docente`, `semana`, `f_Inicio`, `f_Fin`, `grado_y_grupo`, `fecha_L`, `resumen_L`, `fecha_M`, `resumen_M`, `fecha_Mi`, `resumen_Mi`, `fecha_J`, `resumen_J`, `fecha_V`, `resumen_V`, `archivo`) VALUES
(6, '16613', 'Jesús Alejandro', 'Muñoz García', 'Desarrollo y Gestión de Software', 'Chubb', 'Juan Carlos', '12', '2023-03-21', '2023-03-31', '11 C', '2023-02-20', '<p>Hola mundo</p>', '2023-02-21', '<p>Que rollo</p>', '2023-02-22', '<p>Felicidades los ganadores</p>', '2023-02-23', '<p>Bravo amor bravo</p>', '2023-02-24', '<p>Agradecido con el de arriba</p>', NULL),
(7, '16556', 'rodrigo', 'Peña Morales', 'Desarrollo y Gestión de Software', 'N/A', 'Juan Carlos', '12', '2023-03-06', '2023-03-30', '11 C', '2023-02-20', '<p>Esto es increible</p>', '2023-02-21', '<p>Esto es increible</p>', '2023-02-22', '<p>Esto es increible</p>', '2023-02-23', '<p>Esto es increible</p>', '2023-02-24', '<p>Esto es increible</p>', NULL),
(8, '16556', 'rodrigo', 'Peña Morales', 'Desarrollo y Gestión de Software', 'N/A', 'Juan Carlos', '12', '2023-03-06', '2023-03-30', '11 C', '2023-02-20', '<p>Esto es increible</p>', '2023-02-21', '<p>Esto es increible</p>', '2023-02-22', '<p>Esto es increible</p>', '2023-02-23', '<p>Esto es increible</p>', '2023-02-24', '<p>Esto es increible</p>', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `seguimientos`
--

CREATE TABLE `seguimientos` (
  `idSeguimiento` int(11) NOT NULL,
  `matricula` int(11) NOT NULL,
  `nombre` text NOT NULL,
  `carrera` text NOT NULL,
  `empresa` text NOT NULL,
  `tutor` text NOT NULL,
  `semana` text NOT NULL,
  `f_Inicio` date NOT NULL,
  `f_Fin` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `seguimientos`
--

INSERT INTO `seguimientos` (`idSeguimiento`, `matricula`, `nombre`, `carrera`, `empresa`, `tutor`, `semana`, `f_Inicio`, `f_Fin`) VALUES
(1, 16613, 'Jesús Alejandro Muñoz García', 'IDGS', 'Seguros Chubb', 'Juan Carlos de la Garza Gonzalez', '11', '2023-03-13', '2023-03-17'),
(2, 16588, 'Jesús Daniel Enemegio de la Rosa', 'IDGS', 'oxxo', 'Consuelo Elizabeth Perez Duran', '2', '2023-03-06', '2023-03-10'),
(3, 16556, 'Rodrigo Alexis Peña Morales', 'IDGS', 'Sayu', 'Juan Carlos de la Garza Gonzalez', '3', '2023-03-06', '2023-03-10'),
(4, 16557, 'Abraham Ramos Covarrubias', 'IDGS', 'Hotel City Express', 'Maria Ines Lopez Carrillo', '4', '2023-03-06', '2023-03-10'),
(7, 16596, 'Mariany Alejandra Guerrero Aranda', 'Desarrollo y Gestión de Software', 'Sin empresa', 'Gabriela Deyanira Castillo Alvarado', '11', '2023-03-13', '2023-03-17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `idUsuario` int(11) NOT NULL,
  `idPostulado` int(11) NOT NULL,
  `usuario` text NOT NULL,
  `password` text NOT NULL,
  `idDocente` int(11) NOT NULL,
  `idAsesor` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`idUsuario`, `idPostulado`, `usuario`, `password`, `idDocente`, `idAsesor`) VALUES
(48, 8, 'karla01', '12345', 5, 5);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `administradores`
--
ALTER TABLE `administradores`
  ADD PRIMARY KEY (`idAdministrador`);

--
-- Indices de la tabla `asesores`
--
ALTER TABLE `asesores`
  ADD PRIMARY KEY (`idAsesor`);

--
-- Indices de la tabla `docentes`
--
ALTER TABLE `docentes`
  ADD PRIMARY KEY (`idDocente`);

--
-- Indices de la tabla `empresas`
--
ALTER TABLE `empresas`
  ADD PRIMARY KEY (`idEmpresa`);

--
-- Indices de la tabla `evaluacion_a`
--
ALTER TABLE `evaluacion_a`
  ADD PRIMARY KEY (`id_EA`);

--
-- Indices de la tabla `evaluacion_d`
--
ALTER TABLE `evaluacion_d`
  ADD PRIMARY KEY (`id_ED`);

--
-- Indices de la tabla `postulados`
--
ALTER TABLE `postulados`
  ADD PRIMARY KEY (`idPostulado`);

--
-- Indices de la tabla `reportes`
--
ALTER TABLE `reportes`
  ADD PRIMARY KEY (`idReporte`);

--
-- Indices de la tabla `seguimientos`
--
ALTER TABLE `seguimientos`
  ADD PRIMARY KEY (`idSeguimiento`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`idUsuario`),
  ADD UNIQUE KEY `idPostulado` (`idPostulado`),
  ADD UNIQUE KEY `idDocente` (`idDocente`),
  ADD UNIQUE KEY `idAsesor` (`idAsesor`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `administradores`
--
ALTER TABLE `administradores`
  MODIFY `idAdministrador` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `asesores`
--
ALTER TABLE `asesores`
  MODIFY `idAsesor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `docentes`
--
ALTER TABLE `docentes`
  MODIFY `idDocente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `empresas`
--
ALTER TABLE `empresas`
  MODIFY `idEmpresa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `evaluacion_a`
--
ALTER TABLE `evaluacion_a`
  MODIFY `id_EA` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `evaluacion_d`
--
ALTER TABLE `evaluacion_d`
  MODIFY `id_ED` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `postulados`
--
ALTER TABLE `postulados`
  MODIFY `idPostulado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT de la tabla `reportes`
--
ALTER TABLE `reportes`
  MODIFY `idReporte` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `seguimientos`
--
ALTER TABLE `seguimientos`
  MODIFY `idSeguimiento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `idUsuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`idPostulado`) REFERENCES `postulados` (`idPostulado`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
