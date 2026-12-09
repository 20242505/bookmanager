-- Esquema autocontenido de demostración. Seleccionar la base dblibreria antes de importar.
CREATE TABLE IF NOT EXISTS publicadores (
 id_pub INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nombre_pub VARCHAR(150) NOT NULL,
 ciudad VARCHAR(100) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS tiendas (
 id_tienda INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nombre_tienda VARCHAR(150) NOT NULL,
 direccion VARCHAR(200) NOT NULL DEFAULT '',
 ciudad VARCHAR(100) NOT NULL DEFAULT '',
 telefono VARCHAR(30) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS titulos (
 id_titulo INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 titulo VARCHAR(200) NOT NULL,
 tipo VARCHAR(80) NOT NULL,
 id_pub INT UNSIGNED NOT NULL,
 precio DECIMAL(10,2) NOT NULL,
 fecha_pub DATE NULL,
 FOREIGN KEY (id_pub) REFERENCES publicadores(id_pub) ON DELETE RESTRICT,
 CHECK (precio >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT IGNORE INTO publicadores (id_pub,nombre_pub,ciudad) VALUES (1,'Editorial Horizonte','Santo Domingo'),(2,'Editorial Aurora','Santiago'),(3,'Ediciones Mar Azul','La Romana');
INSERT IGNORE INTO tiendas (id_tienda,nombre_tienda,direccion,ciudad,telefono) VALUES (1,'Librería Central','Av. 27 de Febrero','Santo Domingo','809-555-0101'),(2,'Lecturas del Norte','Av. Juan Pablo Duarte','Santiago','809-555-0102'),(3,'Páginas del Este','Av. España','Santo Domingo Este','809-555-0103');
INSERT IGNORE INTO titulos (id_titulo,titulo,tipo,id_pub,precio,fecha_pub) VALUES (1,'Introducción a PHP','Tecnología',1,850.00,'2025-01-12'),(2,'Historias del Caribe','Literatura',2,650.00,'2024-03-14'),(3,'Fundamentos de contabilidad','Educación',3,1200.00,'2025-07-01'),(4,'Diseño de bases de datos','Tecnología',1,1450.00,'2026-02-12');
