# Condominio Las Aralias

Aplicación web para administrar un condominio, con una pantalla para residentes, otra para administración y otra para el guardia. Proyecto de curso hecho en equipo.

## Tecnologías
HTML, CSS, JavaScript, PHP con OCI8 y Oracle Database (PL/SQL).

## Qué incluye
- Gestión de residentes, residencias, visitas, paquetes, vehículos, facturas, servicios, eventos y espacios comunes.
- API en PHP que llama al paquete PL/SQL `FIDE_CONDOMINIO_PKG` y consulta vistas de Oracle.
- Contraseña de la base leída de una variable de entorno, fuera del código.

## Estructura
- `index.html`, `admin.html`, `guardia.html`: pantallas.
- `api/datos.php`: API.
- `config/bd.php`: conexión a la base de datos.

## Cómo ejecutarlo
1. Tener PHP con la extensión OCI8 y acceso a la base de datos.
2. Definir `TNS_ADMIN` (carpeta del wallet de Oracle) y `DB_PASSWORD`.
3. Ejecutar `php -S localhost:8080`.

`INICIAR_SERVIDOR.bat` hace lo mismo, pero antes cierra cualquier proceso que use el puerto 8080.

## Alcance
Los scripts de la base de datos no están incluidos, así que el repositorio muestra el código pero no funciona por sí solo. El wallet tampoco se incluye y no debe subirse.
