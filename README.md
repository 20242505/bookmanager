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
El enunciado no incluye el archivo SQL original: se proporciona un esquema compatible con los nombres de tablas requeridos, con datos ficticios. Si el profesor suministra otro esquema, adaptar las columnas y tipos del modelo a ese archivo. Los datos públicos deben ser únicamente de demostración.
