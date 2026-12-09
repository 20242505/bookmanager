-- Base original del docente: se conservan las tres tablas requeridas sin exponer los registros originales.
-- Importar en la base seleccionada (sin CREATE DATABASE).
SET NAMES utf8mb4;
CREATE TABLE `publicadores` (
  `id_pub` varchar(4) NOT NULL,
  `nombre_pub` varchar(30) NOT NULL,
  `ciudad` varchar(15) NOT NULL,
  `estado` varchar(2) NOT NULL,
  PRIMARY KEY  (`id_pub`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tiendas` (
  `id_tienda` varchar(4) NOT NULL,
  `nombre_tienda` varchar(40) NOT NULL,
  `direcc_tienda` varchar(40) NOT NULL,
  `ciudad` varchar(15) NOT NULL,
  `estado` varchar(2) NOT NULL,
  `pais` varchar(3) NOT NULL,
  `cod_postal` varchar(5) NOT NULL,
  `terminos` varchar(6) NOT NULL,
  PRIMARY KEY  (`id_tienda`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `titulos` (
  `id_titulo` varchar(6) NOT NULL,
  `titulo` varchar(60) NOT NULL,
  `tipo` varchar(15) NOT NULL,
  `id_pub` varchar(4) NOT NULL,
  `precio` double default NULL,
  `avance` double default NULL,
  `total_ventas` int(11) default NULL,
  `notas` varchar(255) NOT NULL,
  `fecha_pub` datetime NOT NULL,
  `contrato` varchar(1) NOT NULL,
  PRIMARY KEY  (`id_titulo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
