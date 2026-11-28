# Arequipa Segura

Aplicación web (Laravel 12, arquitectura MVC) de prevención ciudadana y acceso rápido a servicios de
emergencia para toda la **región Arequipa** (8 provincias y 109 distritos). Proyecto del curso de
**Programación Web** (Universidad Continental), Consolidado 2.

- **Mapa Preventivo:** los ciudadanos reportan **sin cuenta**; un moderador aprueba o rechaza; los reportes
  aprobados se muestran como mapa de calor y vencen a los 7 días. El reporte se ubica eligiendo provincia y
  distrito; el servidor solo acepta puntos dentro de la región y el mapa se puede filtrar por provincia.
- **Enlace de Emergencia Crítica:** botones de llamada (`tel:`) por tipo de emergencia y botón SOS que envía la
  ubicación **una sola vez** a un contacto de confianza (WhatsApp o SMS). Estos casos no se publican en el mapa.

**Equipo:** Llacho Cárdenas Leyna Joneth y Mullisaca Guzman Cristian Josue.

## Requisitos

- PHP 8.2 o superior (con las extensiones habituales de Laravel: mbstring, openssl, pdo_mysql, fileinfo, gd o similar).
- Composer 2.
- MySQL 8 o MariaDB (en Windows, **Laragon Full** trae PHP, Composer y MySQL).

## Instalación (quien revise el proyecto)

El ZIP no incluye `vendor/` ni el archivo `.env`, por lo que hay que generarlos:

```bash
# 1. Instalar las dependencias de PHP
composer install

# 2. Crear el archivo de entorno y la clave de la aplicación
copy .env.example .env          # en Linux/macOS: cp .env.example .env
php artisan key:generate

# 3. Crear la base de datos vacía "arequipa_segura" en MySQL
#    (por ejemplo desde phpMyAdmin o con:  mysql -u root -e "CREATE DATABASE arequipa_segura")
#    Si tu usuario o contraseña de MySQL son distintos, edítalos en .env (DB_USERNAME, DB_PASSWORD).

# 4. Crear las tablas y cargar los datos iniciales
php artisan migrate --seed

# 5. Ejecutar la aplicación
php artisan serve               # http://127.0.0.1:8000
php artisan schedule:work       # (otra terminal) ejecuta el vencimiento automático de reportes
```

Para probar sin MySQL puedes usar SQLite: en `.env` cambia `DB_CONNECTION=sqlite`, borra las demás líneas `DB_*`
y crea el archivo vacío `database/database.sqlite`.

### Cuenta del administrador (sin contraseñas en el repositorio)

El seeder **no contiene contraseñas**. Antes de `php artisan migrate --seed`, define en tu `.env`:

```env
ADMIN_EMAIL=tu-correo@ejemplo.com
ADMIN_PASSWORD=una-contraseña-larga-y-única   # mínimo 12 caracteres; no la subas a GitHub
SEED_DEMO=false                               # true solo en tu computadora: crea cuentas demo con clave aleatoria
```

- Si `ADMIN_EMAIL` o `ADMIN_PASSWORD` faltan, no se crea ninguna cuenta.
- Toda cuenta creada por el seeder o por el administrador debe **cambiar su contraseña en el primer ingreso**
  (`/cuenta/contrasena`).
- Con `SEED_DEMO=true` (nunca en producción) se crean `demo.admin@…` y `demo.moderador@…` con contraseñas aleatorias que
  se muestran una sola vez en la consola.

Los reportes de ejemplo solo se crean si `APP_ENV=local`.

### Páginas principales

| Dirección | Qué es |
|---|---|
| `/` | Inicio (3 opciones) |
| `/mapa` | Mapa preventivo y lista de alertas vigentes |
| `/reportar` | Formulario de reporte (sin cuenta) |
| `/emergencias` | Botones de llamada y botón SOS |
| `/ingresar` | Inicio de sesión de moderadores y administradores |
| `/cuenta/contrasena` | Cambio de la propia contraseña (obligatorio en el primer ingreso) |
| `/panel/reportes` | Moderación de reportes (moderador o administrador) |
| `/admin/categorias`, `/admin/contactos`, `/admin/usuarios` | CRUD del administrador |

## Pruebas automáticas

```bash
php artisan test
```

Son 53 pruebas (usan SQLite en memoria; no tocan la base de datos MySQL). Cubren: envío de reportes sin cuenta,
validación en el servidor, rechazo de archivos que no son imágenes, redirección al login, autorización por roles,
usuarios desactivados, moderación (aprobar, rechazar, eliminar), CRUD de categorías, vencimiento a 7 días, mapa solo
con alertas vigentes, prevención de XSS (texto con `<script>` escapado), entrada con comilla (SQL), módulo de
emergencias, credenciales (seeder sin claves, rotación de cuentas demo, cambio obligatorio de contraseña) y cabeceras
de seguridad (CSP sin JavaScript en línea y HSTS).

## Requisitos de la consigna y dónde se cumplen

| Requisito | Dónde |
|---|---|
| Framework moderno | Laravel 12 |
| Arquitectura MVC | Modelos `app/Models`, vistas `resources/views` (Blade), controladores `app/Http/Controllers`; capa adicional de servicios (`app/Services`) y repositorios (`app/Repositories`) |
| CRUD completo | Reportes (`Panel/ModeracionController`), categorías, contactos de emergencia y usuarios (`Admin/*`) |
| Autenticación y autorización | `Auth/LoginController`, middleware `EnsureRole` (roles `moderador` y `administrador`); los ciudadanos no necesitan cuenta |
| Diseño responsive | `public/css/app.css` (mobile-first, botones de 48 px o más) |
| Seguridad básica | Eloquent y consultas parametrizadas (SQL); Blade escapa la salida con `{{ }}` (XSS); CSRF en formularios; validación en el servidor; `throttle` en reportes y login; contraseñas con hash; archivos privados con tipo y tamaño validados |
| Documentación técnica | Comentarios PHPDoc en cada clase y método, este README y el informe |

## Estructura

```
app/Models/                 Modelos Eloquent (Incidente, Categoria, Evidencia, ContactoEmergencia, ...)
app/Repositories/           Interfaces (Contracts) e implementaciones Eloquent
app/Services/               IncidenteService, ModeracionService, EvidenciaService, VencimientoService, EmergenciaService
app/Http/Controllers/       Públicos, Auth, Panel (moderación) y Admin (CRUD)
app/Http/Middleware/        EnsureRole (autorización por rol)
app/Http/Requests/          Validación (StoreReporteRequest, UpdateReporteRequest)
app/Console/Commands/       incidentes:vencer
config/arequipa.php         Vigencia (7 días), decimales de coordenadas y límites geográficos
database/migrations/        Tablas
resources/views/            Vistas Blade
public/js/                  mapa.js, reportar.js, sos.js
tests/Feature/              Pruebas automáticas
```

## Producción (resumen)

1. `APP_ENV=production`, `APP_DEBUG=false` (sin mensajes de error detallados) y HTTPS.
2. Variables secretas (`APP_KEY`, `DB_*`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`) solo en el panel del hosting, nunca en el repositorio.
3. Ejecutar `php artisan migrate --force` contra la base de datos de producción.
4. Si alguna vez se publicaron contraseñas de demostración: `php artisan seguridad:rotar-cuentas-demo` (cambia y desactiva
   las cuentas `@arequipasegura.test`) y verificar en el sitio publicado que las claves antiguas ya no funcionan.
5. Cron único: `* * * * * cd /ruta/proyecto && php artisan schedule:run >> /dev/null 2>&1`
6. Verificar los números de emergencia desde el panel y configurar copias de seguridad de la base de datos.

## Seguridad

Correcciones aplicadas tras el informe de seguridad del docente (27/11/2026):

| Hallazgo | Corrección |
|---|---|
| H01 y H02 · Credenciales por defecto (CWE-798 / CWE-1392, OWASP A07) | Seeder sin contraseñas (variables de entorno), cuentas demo solo locales y con clave aleatoria, comando `seguridad:rotar-cuentas-demo`, cambio obligatorio de contraseña en el primer ingreso, cierre de otras sesiones al cambiarla (`auth.session`) y contraseñas de 12 caracteres o más. |
| H03 · Sin Content-Security-Policy (CWE-693 / CWE-1021, OWASP A05) | Middleware `CabecerasSeguridad`: CSP sin JavaScript en línea, `frame-ancestors 'none'`, HSTS, `Permissions-Policy`, `X-Frame-Options`, `nosniff` y `Referrer-Policy`. Las confirmaciones de borrado pasaron de `onsubmit` en línea a `public/js/confirmar.js`. Cookies de sesión con `Secure` y `HttpOnly`. |

Verificación rápida en producción:

```bash
curl -sI https://arequipa-segura-hazel.vercel.app/ | grep -iE "content-security|strict-transport|x-frame"
```

## Referencias y licencias

- Laravel, https://laravel.com (MIT).
- Leaflet 1.9.4, https://leafletjs.com (BSD de 2 cláusulas), cargado desde cdnjs.
- Leaflet.heat 0.2.0, https://github.com/Leaflet/Leaflet.heat (BSD de 2 cláusulas, según su repositorio).
- Provincias, distritos y contornos de la región Arequipa (`resources/data/`, detalle en `resources/data/LEEME.md`):
  ubigeo-peru-aumentado de J. M. Castagnetto (MIT) y peru-geojson de J. Eladio (Mozilla Public License 2.0).
- Mapa base y datos: © colaboradores de OpenStreetMap, https://www.openstreetmap.org/copyright (ODbL); la atribución
  aparece en el mapa.
- Tipografía Atkinson Hyperlegible Next (Braille Institute), https://github.com/googlefonts/atkinson-hyperlegible-next
  (SIL Open Font License 1.1, archivo `public/fonts/OFL-AtkinsonHyperlegibleNext.txt`); se aloja en el propio sitio.
- Íconos: SVG propios del proyecto (`resources/views/components/icono.blade.php`), sin librerías externas.
- Tipografía Atkinson Hyperlegible Next (Braille Institute), https://github.com/googlefonts/atkinson-hyperlegible-next
  (SIL Open Font License 1.1, archivo `public/fonts/OFL-AtkinsonHyperlegibleNext.txt`); se aloja en el propio sitio.
- Íconos: SVG propios del proyecto (`resources/views/components/icono.blade.php`), sin librerías externas.

- Código del proyecto: licencia MIT (archivo `LICENSE`).

## Flujo de trabajo con Git del equipo

- Una rama por funcionalidad o tarea (`feature/...`, `docs/...`, `fix/...`) y *pull request* revisado por el otro
  integrante antes de integrar a `main`.
- Mensajes de commit descriptivos en español.
- Cada integrante trabaja con su propio usuario de Git (`git config user.name` y `user.email`).
- Para ver las contribuciones: `git shortlog -sn` y `git log --oneline --author="Nombre"`.
