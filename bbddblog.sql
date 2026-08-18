-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 19-08-2026 a las 00:25:10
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
-- Base de datos: `bbddblog`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `archivos_audio`
--

CREATE TABLE `archivos_audio` (
  `id` int(11) NOT NULL,
  `nombre_archivo` varchar(255) NOT NULL,
  `ruta_archivo` varchar(255) NOT NULL,
  `categoria` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `archivos_audio`
--

INSERT INTO `archivos_audio` (`id`, `nombre_archivo`, `ruta_archivo`, `categoria`) VALUES
(2, 'NIMU-EsGob', 'C:xampphtdocsCursoPHPTableroSonidos2controller/../uploads/EsGob.mp3', 'NIMU'),
(8, 'NIMU-NahseGob', 'C:xampphtdocsCursoPHPTableroSonidos2controller/../uploads/GobNashee.mp3', 'NIMU'),
(9, 'NIMU-Risa', 'C:xampphtdocsCursoPHPTableroSonidos2controller/../uploads/RisaNimuVT.mp3', 'NIMU'),
(10, 'Chi-Interesante', 'C:xampphtdocsCursoPHPTableroSonidos2controller/../uploads/Interesante.mp3', 'Varios'),
(11, 'Solem-LoNiegas', 'C:xampphtdocsCursoPHPTableroSonidos2controller/../uploads/LoNiegas.mp3', 'Solem'),
(12, 'Solem-LoSiguesNegando', 'C:xampphtdocsCursoPHPTableroSonidos2controller/../uploads/LoSiguesNegando.mp3', 'Solem'),
(13, 'Solem-Pito', 'C:xampphtdocsCursoPHPTableroSonidos2controller/../uploads/PITO.mp3', 'Solem'),
(14, 'Solem-Consejo', 'C:xampphtdocsCursoPHPTableroSonidos2controller/../uploads/SolemConsejo.mp3', 'Solem'),
(15, 'Solem-Consejo2', 'C:xampphtdocsCursoPHPTableroSonidos2controller/../uploads/SolemConsejo2.mp3', 'Solem'),
(16, 'Solem-Orgulloso', 'C:xampphtdocsCursoPHPTableroSonidos2controller/../uploads/SolemOrgulloso.mp3', 'Solem'),
(17, 'Solem-Tumama', 'C:xampphtdocsCursoPHPTableroSonidos2controller/../uploads/SolemTuMama.mp3', 'Solem'),
(18, 'Cell-Estupido', 'C:xampphtdocsCursoPHPTableroSonidos2controller/../uploads/Cell - No cabe duda que es un estúpido.mp3', 'Varios'),
(19, 'No entedí nada', 'C:xampphtdocsCursoPHPTableroSonidos2controller/../uploads/La filosofía de un Super Campeón - No entendí nada, pero estoy de acuerdo.mp3', 'Varios'),
(20, 'PatoCuack', 'uploads/stu9-quack-4-352832.mp3', 'Pato');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contenido`
--

CREATE TABLE `contenido` (
  `id` int(11) NOT NULL,
  `Titulo` varchar(30) NOT NULL,
  `Fecha` datetime NOT NULL,
  `Comentario` text NOT NULL,
  `Imagen` varchar(35) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `contenido`
--

INSERT INTO `contenido` (`id`, `Titulo`, `Fecha`, `Comentario`, `Imagen`) VALUES
(5, 'Ejemplo de entrada 5', '2025-12-11 19:18:55', 'Texto de ejemplo para entrada 5', '1656116yoda.jpeg'),
(8, 'Entrada Larga de prueba', '2026-02-26 18:12:21', 'Lorem, ipsum dolor sit amet consectetur adipisicing elit. Nam eligendi accusamus cupiditate quam repellendus dolores ea asperiores magnam, officia reprehenderit ab soluta molestias rerum. Maiores sint doloribus impedit illo blanditiis a error et ex. Similique quis obcaecati corrupti sunt saepe vel quisquam maxime fuga, @Pahuaman sapiente enim unde reiciendis quam blanditiis?\r\n\r\nLorem, ipsum dolor sit amet consectetur adipisicing elit. Nam eligendi accusamus cupiditate quam repellendus dolores ea asperiores magnam, officia reprehenderit ab soluta molestias rerum. Maiores sint doloribus impedit illo blanditiis a error et ex. Similique quis obcaecati corrupti sunt saepe vel quisquam maxime fuga, @Pahuaman sapiente enim unde reiciendis quam blanditiis? ', '0p_Jw3jeLFQ.jpg'),
(10, 'Entrada de Ejemplo para la dem', '2026-02-26 21:52:05', 'Lorem, ipsum dolor sit amet consectetur adipisicing elit. Nam eligendi accusamus cupiditate quam repellendus dolores ea asperiores magnam, officia reprehenderit ab soluta molestias rerum. Maiores sint doloribus impedit illo blanditiis a error et ex. Similique quis obcaecati corrupti sunt saepe vel quisquam maxime fuga, sapiente enim unde reiciendis quam blanditiis? Lorem, ipsum dolor sit amet consectetur adipisicing elit. Nam eligendi accusamus cupiditate quam repellendus dolores ea asperiores magnam, officia reprehenderit ab soluta molestias rerum. Maiores sint doloribus impedit illo blanditiis a error et ex. Similique quis obcaecati corrupti sunt saepe vel quisquam maxime fuga, sapiente enim unde reiciendis quam blanditiis? ', '1a5f282f5afc20b879bd6e5490231807.jp'),
(11, 'Nueva entrada para la demo', '2026-02-26 21:52:49', 'Lorem, ipsum dolor sit amet consectetur adipisicing elit. Nam eligendi accusamus cupiditate quam repellendus dolores ea asperiores magnam, officia reprehenderit ab soluta molestias rerum. Maiores sint doloribus impedit illo blanditiis a error et ex. Similique quis obcaecati corrupti sunt saepe vel quisquam maxime fuga, sapiente enim unde reiciendis quam blanditiis? Lorem, ipsum dolor sit amet consectetur adipisicing elit. Nam eligendi accusamus cupiditate quam repellendus dolores ea asperiores magnam, officia reprehenderit ab soluta molestias rerum. Maiores sint doloribus impedit illo blanditiis a error et ex. Similique quis obcaecati corrupti sunt saepe vel quisquam maxime fuga, sapiente enim unde reiciendis quam blanditiis? ', '16919441.jpeg');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `archivos_audio`
--
ALTER TABLE `archivos_audio`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `contenido`
--
ALTER TABLE `contenido`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `archivos_audio`
--
ALTER TABLE `archivos_audio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `contenido`
--
ALTER TABLE `contenido`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
