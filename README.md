# Condominio Las Aralias

Aplicación web para un condominio, con vistas para residentes, administración y guardia. Proyecto de curso.

## Tecnologías
HTML, CSS, JavaScript, PHP con OCI8 y Oracle (paquete PL/SQL `FIDE_CONDOMINIO_PKG`).

## Estructura
- `index.html`, `admin.html`, `guardia.html`: pantallas.
- `api/datos.php`: API que llama a la base de datos.
- `config/bd.php`: conexión.

## Cómo ejecutarlo
Requiere PHP con OCI8 y la base de datos, cuyos scripts no están incluidos.

1. Definir `TNS_ADMIN` (carpeta del wallet de Oracle) y `DB_PASSWORD`.
2. Ejecutar `php -S localhost:8080`.

`INICIAR_SERVIDOR.bat` hace lo mismo, pero antes cierra cualquier proceso que use el puerto 8080. El wallet no se incluye y no debe subirse.
