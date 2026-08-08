# Sitio web + Panel administrativo — Soft MYE

Sitio institucional en **PHP + MySQL + HTML + CSS + JavaScript**, con un **dashboard privado** para que el equipo gestione las solicitudes de contacto, el catálogo de servicios y el portafolio de proyectos.

## 1. Poner el proyecto en Laragon

1. Copia la carpeta `softmye` completa dentro de `C:\laragon\www\` (así queda `C:\laragon\www\softmye`).
2. Abre Laragon y dale a **Start All** (Apache + MySQL).
3. El sitio quedará disponible en `http://localhost/softmye/` o, si Laragon te generó un dominio automático, en `http://softmye.test/`.

## 2. Crear la base de datos con phpMyAdmin

1. En Laragon, clic derecho → **Database** → **phpMyAdmin** (o entra directo a `http://localhost/phpmyadmin`).
2. Ve a la pestaña **"Importar"**.
3. Selecciona el archivo `database/schema.sql` de este proyecto.
4. Dale a **"Continuar / Go"**.

Esto crea automáticamente:
- La base de datos `softmye_db`.
- Las tablas `administradores`, `solicitudes`, `servicios` y `proyectos`.
- El catálogo actual de 7 servicios y 6 proyectos (los mismos que ya tenías).
- Un usuario administrador de arranque.

**Credenciales del primer administrador:**
```
Correo:      admin@softmye.com
Contraseña:  softmye2026
```


### Conexión a la base de datos

`includes/db.php` ya está configurado con los valores por defecto de Laragon (`host: 127.0.0.1`, usuario `root`, sin contraseña). Si tu instalación usa otro usuario/contraseña, ajústalos ahí.

## 3. Entrar al panel administrativo

Ve a `http://localhost/softmye/admin/login.php` (o `http://softmye.test/admin/login.php`) e inicia sesión con las credenciales de arriba.

### Qué puede hacer el equipo desde el panel

| Sección | Qué hace |
|---|---|
| **Resumen** | Cuenta total de solicitudes, cuántas están nuevas/en proceso/cerradas, y un desglose de cuántas solicitudes hay por cada servicio. |
| **Solicitudes** | Lista todas las solicitudes del formulario de contacto. Se pueden filtrar por estado, por servicio o buscar por nombre/correo. El estado de cada una (Nuevo → En proceso → Contactado → Cerrado) se cambia con un simple *select*, y se puede eliminar una solicitud si ya no aplica. |
| **Servicios** | Agregar, editar, ocultar o eliminar los servicios que se muestran en `servicios.php`. Los cambios se reflejan al instante en el sitio público. |
| **Proyectos** | Igual que servicios, pero para el portafolio de `proyectos.php` (nombre, categoría, año, tecnologías usadas, etc.). |

Todo lo que se agregue, edite o desactive desde el panel se ve reflejado automáticamente en el sitio público — ya no hay que tocar código para actualizar el catálogo.

## 4. Cómo llega una solicitud del formulario al panel

1. Un visitante llena el formulario en `contacto.php`.
2. Los datos se validan y se guardan en la tabla `solicitudes` de MySQL (`procesar_contacto.php`).
3. Aparece de inmediato en **Solicitudes** dentro del panel, con estado "Nuevo".
4. El equipo comercial la revisa, cambia el estado a medida que la va trabajando, y la cierra cuando termina.

## 5. Recomendaciones para seguir mejorando esto

Estas son las que te recomiendo priorizar, en orden:

1. **Cambiar la contraseña del admin semilla.** Ahora mismo se cambia directo en la base de datos: en phpMyAdmin, genera un nuevo hash con esta consulta antes de guardar (o dime y te agrego una pantalla de "cambiar contraseña" dentro del panel).
2. **Notificación por correo.** Ahora mismo una solicitud nueva solo se ve si alguien entra al panel. Se puede agregar el envío automático de un correo al equipo de ventas apenas llega una solicitud (dejé el lugar exacto comentado en `procesar_contacto.php`).
3. **Más de un administrador / roles.** La tabla `administradores` ya soporta varios usuarios y un campo `rol` (`admin`/`editor`); falta la pantalla en el panel para gestionarlos si van a ser más de una persona usándolo.
4. **Protección extra al admin.** El panel ya exige sesión iniciada en cada página, pero para producción real conviene poner también autenticación HTTP a nivel de servidor (o restringir `/admin` por IP) como capa adicional.
5. **Exportar solicitudes a Excel/CSV.** Útil para que el equipo comercial las revise fuera del navegador o las suba a un CRM.
6. **HTTPS cuando esté en un hosting real** (Laragon en local no lo necesita, pero sí en producción).

Dime cuáles quieres que implemente y seguimos por ahí.

## Estructura del proyecto

```
softmye/
├── database/
│   └── schema.sql          → Importar en phpMyAdmin: crea BD, tablas y datos de ejemplo
├── includes/
│   ├── config.php          → Sesión y navegación del sitio público
│   ├── db.php               → Conexión PDO a MySQL (host/usuario/clave de Laragon)
│   ├── data.php             → Catálogo de respaldo si la base de datos no responde
│   ├── header.php / footer.php
├── index.php / servicios.php / proyectos.php / contacto.php
├── procesar_contacto.php    → Valida y guarda cada solicitud en MySQL
├── assets/                  → CSS y JS del sitio público
└── admin/                   → Panel administrativo (requiere iniciar sesión)
    ├── login.php / logout.php
    ├── index.php             → Resumen con estadísticas
    ├── solicitudes.php + solicitud_accion.php
    ├── servicios.php + servicio_guardar.php + servicio_eliminar.php
    ├── proyectos.php + proyecto_guardar.php + proyecto_eliminar.php
    ├── includes/auth.php     → Protege todas las páginas del panel
    └── assets/               → CSS y JS propios del panel
```
