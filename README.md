# SVAROG

Sitio web interno para centralizar la gestión de **historias de usuario, pruebas y despliegues de software** en equipos de desarrollo del sector automotriz. Reúne en un solo tablero lo que hoy suele estar disperso en notas, archivos y herramientas desconectadas.

![Versión](https://img.shields.io/badge/versión-v0.2-blue)
![Estado](https://img.shields.io/badge/Módulo%204-completo-brightgreen)
![PHP](https://img.shields.io/badge/PHP-PDO-777BB4)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1)

## Versión 0.2

Esta versión cierra el **Módulo 4** del proyecto y deja funcionando:

- **Conexión a la base de datos** mediante PDO.
- **Operaciones CRUD** completas sobre las historias de usuario.
- **Interfaz sencilla** con tablero, lista y formularios.
- **Seguridad básica**: inicio de sesión, permisos por rol y bitácora de actividad.

## Funcionalidades

**Acceso y cuenta**

- Inicio de sesión con contraseñas cifradas (`password_hash()`).
- Cambio de contraseña obligatorio en el primer acceso y cambio voluntario después.
- Cierre de sesión con confirmación y expiración por 30 minutos de inactividad.

**Tablero de historias**

- Cuatro columnas de estado: Backlog, En progreso, En revisión/pruebas y Desplegado.
- Alertas por color en cada tarjeta, calculadas por la vista `v_tablero`:
  - **Verde:** al día.
  - **Naranja:** faltan 7 días o menos para la fecha límite.
  - **Rojo:** vencida o con la última prueba fallida.

**CRUD de historias de usuario**

- **Crear:** toda historia nueva nace en Backlog.
- **Consultar:** lista con filtros por estado y prioridad, paginada de 10 en 10, y detalle con pruebas y comentarios.
- **Editar:** una historia desplegada ya no cambia de estado desde el formulario.
- **Eliminar:** con confirmación previa. Se borran en cascada sus comentarios, pruebas y adjuntos. Si la historia ya forma parte de un despliegue, el sistema lo impide y avisa.
- Validación de datos en servidor: título de 5 a 150 caracteres, descripción de 10 a 2000 y fecha límite válida y no anterior a hoy.

**Permisos por rol**

| Rol                  | Alcance                               |
| -------------------- | ------------------------------------- |
| Desarrollador        | Ver tablero, crear y editar historias |
| Líder de proyecto    | Lo anterior y eliminar historias      |
| Personal de sistemas | Ver tablero                           |
| Gerencia             | Solo consulta                         |

Los permisos se cargan al iniciar sesión y se verifican en cada página protegida (respuesta 403 si el rol no corresponde).

**Seguridad**

- Consultas con sentencias preparadas (contra inyección SQL).
- Salida escapada (contra XSS) y token CSRF en todos los formularios.
- Cookie de sesión `httponly` con `SameSite=Lax` y regeneración del identificador al iniciar sesión.
- Mensaje de error genérico en el inicio de sesión.
- Bitácora de actividad: crear, editar, mover de estado, eliminar, iniciar y cerrar sesión, y cambiar contraseña.

## Tecnologías

- **Lenguaje:** PHP con PDO (requiere 7.4 o superior; desarrollado y probado en 8.5)
- **Base de datos:** MySQL 5.7 / 8.x o MariaDB
- **Frontend:** HTML5 y CSS3 (diseño adaptable, sin frameworks)
- **Entorno local:** XAMPP

## Estructura del proyecto

```
SVAROG_WEB_SITE_PROJECT/
├── index.php                  # Tablero
├── login.php                  # Inicio de sesión
├── logout.php                 # Cierre de sesión
├── cambiar_contrasena.php     # Primer acceso y cambio de contraseña
├── historias.php              # Lista de historias
├── historia_nueva.php         # Crear
├── historia_ver.php           # Detalle
├── historia_editar.php        # Editar
├── historia_eliminar.php      # Eliminar
├── conexion.php               # Conexión PDO
├── includes/
│   ├── auth.php               # Sesión, permisos, CSRF y bitácora
│   ├── historias.php          # Catálogos y validación
│   ├── historia_form.php      # Formulario común
│   ├── encabezado.php
│   └── pie.php
└── css/
    └── estilos.css
```

## Instalación y uso local

**Requisitos:** XAMPP (Apache, PHP 7.4 o superior y MySQL/MariaDB) o un entorno equivalente, con la extensión `pdo_mysql` habilitada.

1. **Clonar o copiar el repositorio** en la carpeta pública del servidor (en XAMPP, `htdocs/SVAROG_WEB_SITE_PROJECT`).
2. **Iniciar** Apache y MySQL desde el panel de XAMPP.
3. **Importar una base de datos** compatible con el sitio. El repositorio no la incluye; debe cumplir estas características:
   - Nombre `gestor_historias`, motor InnoDB y codificación `utf8mb4`.
   - Las 15 tablas del modelo: `rol`, `permiso`, `rol_permiso`, `usuario`, `estado`, `prioridad`, `historia_usuario`, `comentario`, `prueba`, `archivo_adjunto`, `autorizacion`, `despliegue`, `despliegue_historia`, `bitacora` y `configuracion_alerta`.
   - La vista `v_tablero`, que calcula el color de alerta de cada historia.
   - Datos iniciales en los catálogos: los 4 roles, los permisos asignados a cada rol, los 4 estados del tablero, las prioridades y la configuración de alertas.
   - Al menos un usuario por rol, con la contraseña guardada con `password_hash()` de PHP.
4. **Configurar la conexión.** Abre `conexion.php` y ajusta servidor, nombre de la base, usuario y contraseña a los de tu entorno local.
5. **Abrir el sitio** en `http://localhost/SVAROG_WEB_SITE_PROJECT/` e iniciar sesión con uno de los usuarios creados.

> **Nota de seguridad:** el usuario administrador de MySQL solo es aceptable en desarrollo local. Antes de publicar el sitio, crea un usuario de base de datos con privilegios mínimos y saca las credenciales del código.

## Estado del desarrollo

**Versión actual: `v0.2` · Módulo 4 completo.**

Ya implementado: conexión a la base de datos, autenticación con roles y permisos, tablero con alertas por color, CRUD de historias de usuario y bitácora de actividad.

**Próximos pasos** (Módulo 5 en adelante):

- Recuperación de contraseña, perfil de usuario, filtros en el tablero y banner de avisos.
- Comentarios y archivos adjuntos desde el sitio.
- Módulos de pruebas, despliegues (con autorización del líder), reportes y administración.
- Elección e integración de un framework ligero de JavaScript.
- Rediseño de la interfaz (menú lateral, buscador y notificaciones) con la identidad visual definitiva.
- Endurecimiento para publicación: usuario de base de datos con privilegios mínimos, HTTPS y respaldos.

## Licencia

Todos los derechos reservados. El código no se publica bajo una licencia de código abierto.
