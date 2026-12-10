<p align="center">
<img width="1344" height="756" alt="watermarked_img_17591842274835237768" src="https://github.com/user-attachments/assets/79bd8f8b-2f5b-42f5-8e32-5d8103ba6acd" />
</p>

<h1 align="center">SVAROG</h1>

<p align="center">
  Sitio web interno para centralizar la gestión de <strong>historias de usuario, pruebas y despliegues de software</strong> en equipos de desarrollo del sector automotriz.<br>
  Reúne en un solo tablero lo que hoy suele estar disperso en notas, archivos y herramientas desconectadas.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/versión-v0.2-blue" alt="Versión v0.2">
  <img src="https://img.shields.io/badge/Módulo%204-completo-brightgreen" alt="Módulo 4 completo">
  <img src="https://img.shields.io/badge/PHP-PDO-777BB4?logo=php&logoColor=white" alt="PHP con PDO">
  <img src="https://img.shields.io/badge/MySQL-MariaDB-4479A1?logo=mysql&logoColor=white" alt="MySQL o MariaDB">
  <img src="https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white" alt="HTML5">
  <img src="https://img.shields.io/badge/CSS3-1572B6?logo=css3&logoColor=white" alt="CSS3">
  <img src="https://img.shields.io/badge/XAMPP-FB7A24?logo=xampp&logoColor=white" alt="XAMPP">
  <img src="https://img.shields.io/badge/Claude-supported-D97757?logo=anthropic&logoColor=white" alt="Claude supported">
</p>

<p align="center">
<img width="1344" height="756" alt="Gemini_Generated_Image" src="https://github.com/user-attachments/assets/3125538f-8aa9-46ce-ab6f-83e92bcb3c89" />
</p>

## Ramas y versiones

| Rama         | Qué contiene                                                                                                                                           |
| ------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------ |
| `main`       | La última versión estable y funcional del proyecto. Este README describe esa versión estable.                                                          |
| `desarrollo` | Los cambios más recientes, las funciones nuevas en pruebas y el avance continuo. Su propio README contiene la información más reciente del desarrollo. |
| `v0.2`       | Respaldo congelado de la entrega de la versión 0.2. No recibe cambios.                                                                                 |

Lo que está en desarrollo se explica en el README de la rama `desarrollo`; lo que ya es estable, en `main`.

### Cómo se versiona

- Cuando una versión se declara estable, se integra a `main` y se congela en una rama propia con el número de versión (`v0.3`, `v0.4`, etc.), igual que se hizo con la `v0.2`.
- Las ramas de versión sirven como respaldo: no se modifican después de congelarse.
- El trabajo nuevo siempre continúa en `desarrollo`.

## Versión actual: v0.2

| Versión           | Descripción                                                                                                                                                                                                            |
| ----------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **v0.1**          | Primera interfaz del proyecto: una vista mínima, sin CRUD, creada para comprobar cómo funcionaba la base de datos.                                                                                                     |
| **v0.2** (actual) | Cierra el **Módulo 4**: conexión a la base de datos mediante PDO, CRUD completo de historias de usuario, interfaz sencilla (tablero, lista y formularios), inicio de sesión, permisos por rol y bitácora de actividad. |

## Módulos del proyecto

El desarrollo sigue cinco módulos de trabajo. Cada uno aporta una parte del sitio.

| Módulo                          | Enfoque                                                                                                                                                                      | Estado         |
| ------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------- |
| **1. Fundamentos**              | Conceptos básicos de diseño y programación web, glosario para ampliar el vocabulario técnico y bases del proyecto práctico.                                                  | Completado     |
| **2. Metodología y planeación** | Metodologías de desarrollo de sitios, cronograma de actividades, requerimientos del cliente, encuestas y bocetos de las pantallas.                                           | Completado     |
| **3. Diseño visual**            | Maquetación de las pantallas bocetadas en el módulo anterior y diseño de elementos como botones, banners y tablas. Los gráficos definitivos se integran en el último módulo. | Completado     |
| **4. Base de datos y CRUD**     | Formulario de historias de usuario y CRUD sobre una base de datos relacional en MySQL. Corresponde a la **v0.2**.                                                            | **Completado** |
| **5. Integración final**        | Integración del sitio con HTML, CSS, JavaScript y frameworks, encuestas de satisfacción y manual de usuario.                                                                 | Siguiente      |

## Módulos funcionales del sitio

El sitio completo tendrá ocho módulos. La v0.2 implementa el CRUD del Módulo 3 y deja avances parciales en otros.

| Módulo                      | Descripción                                                                                            | Estado                                                             |
| --------------------------- | ------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------ |
| **1. Inicio de sesión**     | Acceso con usuario y contraseña, primer acceso con cambio de contraseña y recuperación de contraseña.  | Parcial (falta la recuperación)                                    |
| **2. Tablero**              | Vista de las historias por estado, con alertas por color y filtros por responsable, prioridad y fecha. | Parcial (faltan filtros y banner de avisos)                        |
| **3. Historias de usuario** | Crear, consultar, editar y eliminar historias, con comentarios y archivos adjuntos.                    | Parcial (CRUD listo; faltan comentarios y adjuntos desde el sitio) |
| **4. Pruebas**              | Registrar resultados de pruebas, consultar su historial y revisar las fallidas pendientes.             | Pendiente                                                          |
| **5. Despliegues**          | Autorizar (solo el líder de proyecto), registrar y consultar el historial de despliegues.              | Pendiente                                                          |
| **6. Reportes**             | Avance general, resultados de pruebas, despliegues realizados y tareas vencidas o próximas a vencer.   | Pendiente                                                          |
| **7. Administración**       | Gestión de usuarios, roles y permisos, bitácora de actividad y configuración de alertas.               | Pendiente                                                          |
| **8. Mi cuenta**            | Perfil, cambio de contraseña y cierre de sesión.                                                       | Parcial (falta el perfil)                                          |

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

El modelo de datos define los permisos completos de cada rol. En la v0.2 solo están activos los que corresponden a funciones ya implementadas.

| Rol                      | Permisos definidos en el modelo                                                                                                  | Activos en la v0.2                              |
| ------------------------ | -------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------- |
| **Desarrollador**        | Ver tablero, crear y editar historias, registrar pruebas, registrar despliegues y ver reportes                                   | Ver tablero, crear y editar historias           |
| **Líder de proyecto**    | Lo del desarrollador, más eliminar historias y autorizar despliegues                                                             | Ver tablero, crear, editar y eliminar historias |
| **Personal de sistemas** | Ver tablero y reportes, administrar usuarios (alta y asignación de roles y permisos), configurar alertas y consultar la bitácora | Ver tablero                                     |
| **Gerencia**             | Ver tablero y reportes (solo lectura)                                                                                            | Ver tablero                                     |

Los permisos se cargan al iniciar sesión y se verifican en cada página protegida (respuesta 403 si el rol no corresponde). Las funciones de administración, pruebas, despliegues y reportes llegarán en versiones posteriores.

**Seguridad**

- Consultas con sentencias preparadas (contra inyección SQL).
- Salida escapada (contra XSS) y token CSRF en todos los formularios.
- Cookie de sesión `httponly` con `SameSite=Lax` y regeneración del identificador al iniciar sesión.
- Mensaje de error genérico en el inicio de sesión.
- Bitácora de actividad: crear, editar, mover de estado, eliminar, iniciar y cerrar sesión, y cambiar contraseña.

## Tecnologías

**En uso (v0.2)**

- **Lenguaje:** PHP con PDO (requiere 7.4 o superior; desarrollado y probado en 8.5)
- **Base de datos:** MySQL 5.7 / 8.x o MariaDB
- **Frontend:** HTML5 y CSS3 puros, con diseño adaptable y sin frameworks
- **Entorno local:** XAMPP

**Planeado**

- **Frontend:** incorporar JavaScript y un framework o librería de interfaz ligera (como Bootstrap o similar). La elección está por definirse.

## Estructura del proyecto (v0.2)

Esta es la estructura de archivos de la versión 0.2; cambiará conforme se agreguen módulos.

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

## Documentación

Este README ofrece un resumen del proyecto. La información ampliada está en la [Wiki del repositorio](https://github.com/AltdorfDev/SVAROG_WEB_SITE_PROJECT/wiki).

## Estado del desarrollo

**Versión actual: `v0.2` · Módulo 4 completo.**

Ya implementado: conexión a la base de datos, autenticación con roles y permisos, tablero con alertas por color, CRUD de historias de usuario y bitácora de actividad.

**Próximos pasos** (Módulo 5 en adelante):

- Recuperación de contraseña, perfil de usuario, filtros en el tablero y banner de avisos.
- Comentarios y archivos adjuntos desde el sitio.
- Módulos de pruebas, despliegues (con autorización del líder), reportes y administración.
- Alta de usuarios con sus respectivos roles, a cargo de un rol nuevo o de uno existente actualizado (por definir).
- Elección e integración de JavaScript y un framework o librería de interfaz para el frontend.
- Rediseño de la interfaz (menú lateral, buscador y notificaciones) con la identidad visual definitiva.
- Endurecimiento para publicación: usuario de base de datos con privilegios mínimos, HTTPS y respaldos.
- Y mucho más: esta lista es solo el comienzo y el proyecto seguirá creciendo con nuevas funcionalidades.

Además de las mejoras de alerta, panel de atención y reprogramación con historial (seguimiento en la pestaña **Issues**), se planean tres funciones más, en este orden:

| Orden | Función                                                                    | Qué hará                                                                                                                               | Requisitos previos                                                                    | Estado   |
| ----- | -------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------- | -------- |
| 1     | **Notificaciones dentro del sitio** (ícono de avisos)                      | Avisará cuando una historia venza, cuando falten 3 días para su fecha límite y cuando una prueba falle; cada aviso se marca como leído | Panel de atención y motivo de la alerta; tabla nueva de notificaciones                | Planeado |
| 2     | **Resumen de vencidas para el líder de proyecto y gerencia** (reporte 6.4) | Mostrará las historias vencidas y próximas a vencer, con un indicador de cumplimiento de fechas                                        | Módulo de reportes (nodos 6.1 a 6.4)                                                  | Planeado |
| 3     | **Correo automático de vencidas**                                          | Enviará por correo el resumen de historias vencidas a los responsables y al líder                                                      | Servidor de correo y tarea programada en el servidor; notificaciones dentro del sitio | Planeado |

Las funciones se desarrollan por bloques de planeación (sprints) y cada una se abre como un issue antes de iniciarse.

## Visión a futuro

Una vez concluido el diplomado, el proyecto seguirá evolucionando. Una de las ideas es una **gráfica en forma de red neuronal** que conecte tareas, proyectos, personas, objetivos y departamentos, para ver de un vistazo cómo se relaciona el trabajo de toda la organización. Además hay otras ideas en consideración que se irán sumando al repositorio.

## Licencia

Todos los derechos reservados. El código no se publica bajo una licencia de código abierto.

## Créditos

Proyecto desarrollado con el apoyo de [Claude](https://claude.ai), el asistente de IA de Anthropic, en tareas de programación, documentación y revisión. <img src="https://img.shields.io/badge/Claude-supported-D97757?logo=anthropic&logoColor=white" alt="Claude supported" align="center">
