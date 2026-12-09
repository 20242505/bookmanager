# BookManager
Proyecto final individual de Programación Web (ITLA). Gestión de tiendas y títulos mediante PHP 8, PDO, MySQL y un dashboard Bootstrap 5.

## Instalación local
1. Clonar el repositorio o descargarlo. Colocar la carpeta en el directorio web de Laragon/XAMPP.
2. Crear la base `dblibreria` en MySQL y seleccionarla en phpMyAdmin. Importar `database/dblibreria.sql`.
3. Copiar `config/local.example.php` como `config/local.php` y editar las credenciales locales; nunca subir este archivo a Git.
4. Abrir desde el servidor web. Alternativamente ejecutar `php -S 127.0.0.1:8080` en la raíz y visitar http://127.0.0.1:8080.

## Arquitectura
- `config/database.php`: clase Database, PDO encapsulado.
- `models/Tienda.php` y `models/Titulo.php`: CRUD con sentencias preparadas, validación y acceso a editoriales.
- `views/tiendas/`, `views/titulos/`: listado, creación, edición, eliminación con confirmación. Controlador común en `includes/crud.php`.
- `includes/`: plantilla compartida, sesión, CSRF y escape de salida.
- `assets/`: estilos responsivos y filtro de tablas.
- `database/`: esquema de demostración y datos iniciales.

## Publicación InfinityFree
1. Crear un hosting gratuito y una base MySQL en el panel.
2. Seleccionar esa base en phpMyAdmin e importar el SQL (no contiene CREATE DATABASE).
3. Subir el contenido de esta carpeta a htdocs, conservando subdirectorios.
4. Crear config/local.php con host, puerto, nombre asignado, usuario y contraseña del servidor. No publicar credenciales en GitHub.
5. Visitar el subdominio HTTPS y probar alta, lectura, actualización y eliminación de ambos módulos.

## Nota sobre el esquema
Se utiliza el archivo original Base Datos Libreria.sql entregado por el docente. El repositorio conserva la estructura de las tres tablas requeridas (tiendas, titulos y publicadores), con motor InnoDB y codificación utf8mb4 para compatibilidad moderna. Importa los registros del archivo entregado por el docente por separado. Los identificadores de texto mantienen sus ceros iniciales. Las restantes tablas no son necesarias para este CRUD.

## Aplicación publicada
https://bookmanagerpedroeusebio.freehosting.dev

Base remota importada en InfinityFree y CRUD de tiendas y títulos comprobado (crear, consultar, editar y eliminar); registros temporales retirados al finalizar las pruebas.
