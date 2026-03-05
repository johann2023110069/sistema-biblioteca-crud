-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 04-03-2026 a las 04:30:14
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- Base de datos: `biblioteca`

CREATE TABLE `libros` (
  `id` int(11) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `autor` varchar(100) NOT NULL,
  `anio_publicacion` int(4) NOT NULL,
  `genero` varchar(50) NOT NULL,
  `editorial` varchar(100) NOT NULL,
  `isbn` varchar(20) NOT NULL,
  `numero_paginas` int(11) NOT NULL,
  `idioma` varchar(50) NOT NULL,
  `disponibilidad` tinyint(1) NOT NULL,
  `fecha_registro` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `libros` (`id`, `titulo`, `autor`, `anio_publicacion`, `genero`, `editorial`, `isbn`, `numero_paginas`, `idioma`, `disponibilidad`, `fecha_registro`) VALUES
(1, 'Cien años de soledad', 'Gabriel García Márquez', 1967, 'Realismo mágico', 'Sudamericana', '9780307474728', 417, 'Español', 1, '2026-03-01 23:26:04'),
(2, '1984', 'George Orwell', 1947, 'Distopía', 'Secker & Warburg', '9780451524935', 328, 'Inglés', 1, '2026-03-01 23:26:04'),
(3, 'El Principito', 'Antoine de Saint-Exupéry', 1947, 'Fábula', 'Reynal & Hitchcock', '9780156012195', 96, 'Francés', 1, '2026-03-01 23:26:04'),
(4, 'Don Quijote de la Mancha', 'Miguel de Cervantes', 1605, 'Novela', 'Francisco de Robles', '9788420412146', 863, 'Español', 0, '2026-03-01 23:26:04'),
(5, 'Harry Potter y la piedra filosofal', 'J.K. Rowling', 1997, 'Fantasía', 'Bloomsbury', '9780747532699', 223, 'Inglés', 1, '2026-03-01 23:26:04'),
(7, 'Divina comedia', 'Dante Alighieri', 1465, 'Drama', 'Porrua', '2334545645', 245, 'Español', 1, '2026-03-02 00:03:09'),
(8, 'El color de tu nombre', 'Ara de Haro', 2013, 'Sin género', 'Sin editorial', '0000000000', 100, 'Español', 1, '2026-03-02 10:16:11');

ALTER TABLE `libros`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `libros`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
